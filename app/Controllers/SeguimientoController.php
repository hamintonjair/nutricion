<?php

namespace App\Controllers;

use App\Models\ProgresoModel;
use CodeIgniter\Controller;
use App\Models\UserModel;

class SeguimientoController extends Controller
{
    protected $salud;
    protected $usuario;

    public function __construct()
    {
        $this->salud = new ProgresoModel();
        $this->usuario = new UserModel();
    }

    public function seguimiento()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }
        helper(['form']);
        $userId = (int) session()->get('id');
        $db = \Config\Database::connect();
        $ultimo = $db->table('progreso_salud')
            ->where('user_id', $userId)
            ->orderBy('fecha_registro', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/seguimiento/registro', ['ultimo' => $ultimo]);
        echo view('layout/admin/footer');
    }

    public function guardar()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }
        helper(['form']);
        $session = session();

        $peso = str_replace(',', '.', trim((string) $this->request->getPost('peso')));
        $grasa = str_replace(',', '.', trim((string) $this->request->getPost('grasa_corporal')));
        $masa = str_replace(',', '.', trim((string) $this->request->getPost('masa_muscular')));
        $fecha = trim((string) $this->request->getPost('fecha_registro')) ?: date('Y-m-d');

        if ($peso === '' || !is_numeric($peso) || (float) $peso < 20 || (float) $peso > 300) {
            $session->setFlashdata('errors', 'Ingresa un peso válido en kilogramos (entre 20 y 300 kg).');
            return redirect()->to(base_url('/seguimiento'));
        }

        $userId = (int) $session->get('id');
        $data = [
            'user_id'        => $userId,
            'peso'           => round((float) $peso, 2),
            'grasa_corporal' => ($grasa !== '' && is_numeric($grasa)) ? round((float) $grasa, 2) : null,
            'masa_muscular'  => ($masa !== '' && is_numeric($masa)) ? round((float) $masa, 2) : null,
            'fecha_registro' => $fecha,
        ];

        $this->salud->guardarProgreso($data);
        // Sincronizar peso actual del perfil
        $this->usuario->update($userId, ['peso' => $data['peso']]);

        $session->setFlashdata('success', 'Progreso registrado correctamente.');
        return redirect()->to(base_url('/progreso'));
    }

    public function progreso()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }

        $userId = (int) $session->get('id');
        $db = \Config\Database::connect();
        $todos = $db->table('progreso_salud')
            ->where('user_id', $userId)
            ->orderBy('fecha_registro', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $fechas = [];
        $pesos = [];
        $grasas = [];
        $masas = [];
        foreach ($todos as $dato) {
            $fechas[] = $dato['fecha_registro'];
            $pesos[] = $dato['peso'] !== null ? (float) $dato['peso'] : null;
            $grasas[] = $dato['grasa_corporal'] !== null ? (float) $dato['grasa_corporal'] : null;
            $masas[] = $dato['masa_muscular'] !== null ? (float) $dato['masa_muscular'] : null;
        }

        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/seguimiento/visualizacion', [
            'fechas'                 => $fechas,
            'pesos'                  => $pesos,
            'grasas'                 => $grasas,
            'masas'                  => $masas,
            'datosProgresoRestantes' => array_reverse($todos),
        ]);
        echo view('layout/admin/footer');
    }

    public function eliminarProgreso()
    {
        $session = session();
        if (empty($session->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }
        $id = (int) $this->request->getPost('id');
        $userId = (int) $session->get('id');
        $db = \Config\Database::connect();
        if ($id > 0) {
            $db->table('progreso_salud')->where('id', $id)->where('user_id', $userId)->delete();
            $session->setFlashdata('success', 'Registro eliminado correctamente.');
        } else {
            $fecha = $this->request->getPost('fecha_registro');
            $this->salud->eliminarProgreso($userId, $fecha);
            $session->setFlashdata('success', 'Registro eliminado correctamente.');
        }
        return redirect()->to(base_url('/progreso'));
    }
}
