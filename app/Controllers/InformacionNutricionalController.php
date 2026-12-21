<?php

namespace App\Controllers;

use App\Models\AlimentoLocalModel;
use CodeIgniter\Controller;

class InformacionNutricionalController extends Controller
{
    protected AlimentoLocalModel $alimentoModel;

    public function __construct()
    {
        $this->alimentoModel = new AlimentoLocalModel();
    }

    // Tabla interactiva de información nutricional de alimentos (100% local en español)
    public function informacion_alimentos()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $data['alimentos'] = $this->alimentoModel->buscar();
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/nutricion/informacion_nutricional', $data);
        echo view('layout/admin/footer');
    }

    // Calculadora nutricional interactiva de platos/recetas (suma exacta por gramos)
    public function calculadora_nutricional()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $data['alimentos'] = $this->alimentoModel->buscar();
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/nutricion/calculadora_nutricional', $data);
        echo view('layout/admin/footer');
    }

    // Buscar alimentos por nombre, categoría o calorías máximas
    public function buscarAlimento()
    {
        $q = trim((string) $this->request->getPost('q'));
        $maxCal = $this->request->getPost('calorias_diarias');
        $maxCalFloat = ($maxCal !== null && $maxCal !== '') ? (float) $maxCal : null;

        $alimentos = $this->alimentoModel->buscar($q, $maxCalFloat);
        return $this->response->setJSON(['success' => true, 'alimentos' => $alimentos]);
    }

    // Calcular macros de una lista de ingredientes locales
    public function calcularInformacionReceta()
    {
        $q = trim((string) $this->request->getPost('ingrediente'));
        $alimentos = $this->alimentoModel->buscar($q);
        return $this->response->setJSON(['success' => true, 'alimentos' => $alimentos]);
    }
}
