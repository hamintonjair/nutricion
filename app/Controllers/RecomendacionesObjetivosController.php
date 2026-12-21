<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\RecetaLocalModel;

class RecomendacionesObjetivosController extends Controller
{
    protected UserModel $usuario;
    protected RecetaLocalModel $recetaModel;

    public function __construct()
    {
        $this->usuario = new UserModel();
        $this->recetaModel = new RecetaLocalModel();
    }

    public function recomendacionesObjetivos()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $userId = $session->get('id');
        $perfil = $this->usuario->find($userId);
        if (!$perfil) {
            return redirect()->to(base_url('/perfil'));
        }

        $objetivos = [
            'objetivo_salud'        => $perfil['objetivo_salud'] ?: 'mantener salud',
            'calorias_diarias'      => (int) ($perfil['calorias_diarias'] ?: 2000),
            'carbohidratos_diarios' => (int) ($perfil['carbohidratos_diarios'] ?: 220),
            'proteinas_diarias'     => (int) ($perfil['proteinas_diarias'] ?: 130),
            'grasas_diarias'        => (int) ($perfil['grasas_diarias'] ?: 60),
        ];

        $recetas = $this->filtrarPorObjetivos($objetivos);

        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/recomendaciones/recomendaciones_objetivos', [
            'userId'    => $userId,
            'objetivos' => $objetivos,
            'recetas'   => $recetas,
        ]);
        echo view('layout/admin/footer');
    }

    public function darRecomendaciones()
    {
        $perfil = $this->usuario->find(session()->get('id'));
        if (!$perfil) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Perfil no encontrado.']);
        }
        $objetivos = [
            'objetivo_salud'   => $perfil['objetivo_salud'] ?: 'mantener salud',
            'calorias_diarias' => (int) ($perfil['calorias_diarias'] ?: 2000),
        ];
        return $this->response->setJSON(['ok' => true, 'recetas' => $this->filtrarPorObjetivos($objetivos)]);
    }

    private function filtrarPorObjetivos(array $objetivos): array
    {
        $obj = strtolower(trim((string) ($objetivos['objetivo_salud'] ?? '')));
        $maxPorComida = max(450, (int) round(($objetivos['calorias_diarias'] ?: 2000) * 0.42));

        $todas = $this->recetaModel->where('estado', 1)->findAll();
        $coinciden = array_values(array_filter($todas, static function ($r) use ($obj, $maxPorComida) {
            $calOk = (int) $r['calorias'] <= $maxPorComida;
            $objOk = ($obj === '' || $obj === 'otro' || strtolower((string) $r['objetivo']) === $obj);
            return $calOk && $objOk;
        }));

        return !empty($coinciden) ? $coinciden : array_slice($todas, 0, 12);
    }
}
