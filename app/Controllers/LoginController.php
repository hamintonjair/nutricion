<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AppConfigModel;
use App\Libraries\NotificacionEmailService;

class LoginController extends BaseController
{
    protected UserModel $usuario;

    public function __construct()
    {
        $this->usuario = new UserModel();
    }

    public function index(): string
    {
        return view('layout/login/login');
    }

    public function authenticate()
    {
        $session = session();
        $email = trim((string) $this->request->getVar('email'));
        $password = (string) $this->request->getVar('password');
        $user = $this->usuario->where('email', $email)->first();

        if ($user) {
            if (isset($user['estado']) && (int) $user['estado'] === 0) {
                $session->setFlashdata('error', 'Tu cuenta se encuentra desactivada. Contacta al administrador.');
                return redirect()->to(base_url('/login'));
            }
            if (password_verify($password, $user['password'])) {
                $rol = strtolower((string) ($user['rol'] ?? 'usuario'));
                $session->set([
                    'id'        => $user['id'],
                    'nombre'    => $user['nombre'],
                    'apellidos' => $user['apellidos'],
                    'email'     => $user['email'],
                    'rol'       => $rol,
                    'logged_in' => true,
                ]);
                $session->setFlashdata('success', 'Bienvenido(a), ' . $user['nombre']);
                return redirect()->to(base_url($rol === 'admin' ? '/admin' : '/dashboard'));
            }
            $session->setFlashdata('error', 'Contraseña incorrecta.');
            return redirect()->to(base_url('/login'));
        }

        $session->setFlashdata('error', 'Correo electrónico no registrado.');
        return redirect()->to(base_url('/login'));
    }

    public function recuperarPassword()
    {
        $email = trim((string) $this->request->getPost('email'));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Ingresa un correo electrónico válido.']);
        }
        $user = $this->usuario->where('email', $email)->first();
        if (!$user) {
            return $this->response->setJSON(['ok' => false, 'message' => 'No encontramos ninguna cuenta registrada con ese correo.']);
        }

        $tempPass = substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789'), 0, 8);
        $this->usuario->update($user['id'], ['password' => password_hash($tempPass, PASSWORD_DEFAULT)]);

        $mail = new NotificacionEmailService();
        $marca = AppConfigModel::obtenerMarca()['nombre'];
        $res = $mail->enviar(
            $email,
            'Recuperación de contraseña — ' . $marca,
            '<p>Hola <strong>' . htmlspecialchars((string) $user['nombre'], ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
            . '<p>Solicitaste recuperar tu contraseña en <strong>' . htmlspecialchars($marca, ENT_QUOTES, 'UTF-8') . '</strong>. Aquí tienes tu nueva contraseña temporal:</p>'
            . '<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 18px;margin:14px 0;font-size:18px;text-align:center;">'
            . '<strong><code>' . htmlspecialchars($tempPass, ENT_QUOTES, 'UTF-8') . '</code></strong></div>'
            . '<p>Ingresa con esta clave y cámbiala desde <strong>Gestión de Perfil</strong>.</p>'
        );

        if (!empty($res['ok'])) {
            return $this->response->setJSON(['ok' => true, 'message' => 'Enviamos una nueva contraseña temporal a ' . $email . '.']);
        }

        return $this->response->setJSON([
            'ok' => false,
            'message' => 'No se pudo enviar el correo (' . ($res['message'] ?? 'servicio no configurado') . '). Pide al administrador configurar el correo en Administración > Configuración.',
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('/login'));
    }
}
