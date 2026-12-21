<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PlanificadorModel;

class PlanificarController extends Controller
{
    protected $planificar;

    public function __construct()
    {
        $this->planificar = new PlanificadorModel();
    }

    public function planificar()
    {
        $session = session();

        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        } else {

            $userId = $session->get('id');
            $data['planificacion'] = $this->planificar->getPlanificacion($userId);

            echo view('layout/admin/header');
            echo view('layout/admin/navbar');
            echo view('layout/admin/sidebar');
            echo view('layout/planificador/planificador', $data);
            echo view('layout/admin/footer');
        }
    }

    public function guardarPlanificacion()
    {
        $userId = (int) session()->get('id');
        $planificacion = $this->request->getPost('planificacion') ?? [];
        $db = \Config\Database::connect();

        foreach ($planificacion as $dia => $comidas) {
            $des = trim((string) ($comidas['desayuno'] ?? ''));
            $alm = trim((string) ($comidas['almuerzo'] ?? ''));
            $cen = trim((string) ($comidas['cena'] ?? ''));
            if ($des === '' && $alm === '' && $cen === '') {
                continue;
            }
            $existente = $db->table('planificador')
                ->where('user_id', $userId)
                ->where('dia', $dia)
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            $data = [
                'user_id'   => $userId,
                'dia'       => $dia,
                'desayuno'  => $des,
                'almuerzo'  => $alm,
                'cena'      => $cen,
                'realizado' => isset($comidas['realizado']) ? (int) $comidas['realizado'] : ($existente['realizado'] ?? 0),
            ];
            if ($existente) {
                $db->table('planificador')->where('id', $existente['id'])->update($data);
            } else {
                $db->table('planificador')->insert($data);
            }
        }

        session()->setFlashdata('success', 'Planificación semanal guardada correctamente.');
        return redirect()->to(base_url('/planificar-comidas'));
    }
    public function eliminar($user_id, $dia, $id)
    {
        // Cargar el modelo que maneja la planificación
    
        // Validar la existencia del registro
        $registro = $this->planificar->obtener_planificacion( $id,$user_id, $dia);
    
        if ($registro) {
            // Si existe, eliminar
            $this->planificar->eliminar_planificacion($user_id, $dia, $id);
           session()->setFlashdata('success', 'Planificación eliminada exitosamente.');
        } else {
            // Si no existe, mostrar error
            session()->setFlashdata('errors', 'No se encontró la planificación para eliminar.');
        }
    
        // Redirigir a la página de planificación
        return redirect()->to(base_url('/planificar-comidas'));
    }
    // actualizar
    public function update($id){
       
        $session = session();
        // Validar la existencia del registro
        $user_id =$session->get('id');

        $dia = $this->request->getPost('dia');
      
        $registro = $this->planificar->obtener_planificacion($id, $user_id, $dia);
        
        if ($registro) {
            // Si existe, obtener los datos del formulario
            $datos = $this->request->getPost();
            // Actualizar los datos del registro
            $this->planificar->actualizar_planificacion($id, $user_id, $dia, $datos);
            session()->setFlashdata('success', 'Planificación actualizada exitosamente.');
        } else {
            // Si no existe, mostrar error
            session()->setFlashdata('errors', 'No se encontró la planificación para actualizar.');
    
        }
        return redirect()->to(base_url('/planificar-comidas'));

    }

    // Agregar una receta directamente al planificador semanal en 1 clic
    public function agregarReceta()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesión expirada.']);
        }

        $userId = (int) $session->get('id');
        $dia = trim((string) $this->request->getPost('dia')) ?: 'Lunes';
        $comida = strtolower(trim((string) $this->request->getPost('comida')));
        $titulo = trim((string) $this->request->getPost('titulo'));

        if (!in_array($comida, ['desayuno', 'almuerzo', 'cena'], true) || $titulo === '') {
            return $this->response->setJSON(['ok' => false, 'message' => 'Selecciona el día y el tiempo de comida.']);
        }

        $db = \Config\Database::connect();
        $existente = $db->table('planificador')
            ->where('user_id', $userId)
            ->where('dia', $dia)
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        if ($existente) {
            $db->table('planificador')->where('id', $existente['id'])->update([$comida => $titulo]);
        } else {
            $data = [
                'user_id'   => $userId,
                'dia'       => $dia,
                'desayuno'  => $comida === 'desayuno' ? $titulo : '',
                'almuerzo'  => $comida === 'almuerzo' ? $titulo : '',
                'cena'      => $comida === 'cena' ? $titulo : '',
                'realizado' => 0,
            ];
            $db->table('planificador')->insert($data);
        }

        return $this->response->setJSON([
            'ok' => true,
            'message' => '"' . $titulo . '" agregada al ' . ucfirst($comida) . ' del ' . $dia . '.',
        ]);
    }

    // Vista limpia lista para imprimir / guardar como PDF del plan semanal
    public function exportarPdf()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $userId = (int) $session->get('id');
        $userModel = new \App\Models\UserModel();
        $data['perfil'] = $userModel->find($userId);
        $data['planificacion'] = $this->planificar->getPlanificacion($userId);
        $data['marca'] = \App\Models\AppConfigModel::obtenerMarca();

        return view('layout/planificador/plan_pdf', $data);
    }

}