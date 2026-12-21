<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UserModel;
use App\Models\RecetaLocalModel;

class DashboardController extends Controller
{
    protected UserModel $usuario;

    public function __construct()
    {
        $this->usuario = new UserModel();
    }

    public function dashboard()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $userId = (int) $session->get('id');
        $user = $this->usuario->find($userId);
        $db = \Config\Database::connect();

        // Progreso reciente para gráfica del dashboard
        $progresos = $db->table('progreso_salud')
            ->where('user_id', $userId)
            ->orderBy('fecha_registro', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();
        $ultimos = array_slice($progresos, -10);

        // Planificador de la semana y menú del día actual
        $planes = $db->table('planificador')
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $porDia = [];
        foreach ($planes as $p) {
            if (!isset($porDia[$p['dia']]) && (!empty($p['desayuno']) || !empty($p['almuerzo']) || !empty($p['cena']))) {
                $porDia[$p['dia']] = $p;
            }
        }
        $diasMap = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];
        $diaHoy = $diasMap[(int) date('N')] ?? 'Lunes';
        $menuHoy = $porDia[$diaHoy] ?? null;

        $diasPlanificados = count($porDia);
        $diasCumplidos = count(array_filter($porDia, static fn($r) => !empty($r['realizado'])));

        $recetaModel = new RecetaLocalModel();
        $recetasSugeridas = array_slice($recetaModel->recomendarPorPerfil($user ?: []), 0, 3);

        $data = [
            'user'              => $user,
            'ultimos_progresos' => $ultimos,
            'dia_hoy'           => $diaHoy,
            'menu_hoy'          => $menuHoy,
            'dias_planificados' => $diasPlanificados,
            'dias_cumplidos'    => $diasCumplidos,
            'recetas_sugeridas' => $recetasSugeridas,
        ];

        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/perfil/dashboard', $data);
        echo view('layout/admin/footer');
    }
}
