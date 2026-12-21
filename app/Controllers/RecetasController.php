<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\RecetaLocalModel;

class RecetasController extends Controller
{
    protected RecetaLocalModel $recetaModel;

    public function __construct()
    {
        $this->recetaModel = new RecetaLocalModel();
    }

    // Recetario saludable y buscador por ingredientes (100% catálogo propio en español)
    public function sugerencias()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $data['recetas'] = $this->recetaModel->where('estado', 1)->orderBy('categoria', 'ASC')->findAll();
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/planificador/sugerencias', $data);
        echo view('layout/admin/footer');
    }

    // Buscar recetas por ingrediente, nombre o dieta desde el catálogo local
    public function buscar_recetas()
    {
        $ingrediente = trim((string) $this->request->getPost('ingrediente'));
        $categoria = trim((string) $this->request->getPost('categoria'));
        $dieta = trim((string) $this->request->getPost('dieta'));

        $recetas = $this->recetaModel->buscarPorIngrediente($ingrediente);
        if ($categoria !== '') {
            $recetas = array_values(array_filter($recetas, static fn($r) => strcasecmp((string) $r['categoria'], $categoria) === 0));
        }
        if ($dieta !== '') {
            $recetas = array_values(array_filter($recetas, static fn($r) => strcasecmp((string) $r['tipo_dieta'], $dieta) === 0));
        }

        return $this->response->setJSON(['ok' => true, 'recetas' => $recetas]);
    }
}
