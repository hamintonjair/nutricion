<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\AppConfigModel;
use App\Models\RecetaLocalModel;
use App\Models\AlimentoLocalModel;
use App\Libraries\NotificacionEmailService;

class AdminController extends BaseController
{
    protected UserModel $userModel;
    protected AppConfigModel $configModel;
    protected RecetaLocalModel $recetaModel;
    protected AlimentoLocalModel $alimentoModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->configModel = new AppConfigModel();
        $this->recetaModel = new RecetaLocalModel();
        $this->alimentoModel = new AlimentoLocalModel();
    }

    private function esAdmin(): bool
    {
        return !empty(session()->get('logged_in')) && strtolower((string) session()->get('rol')) === 'admin';
    }

    private function denegarSiNoAdmin()
    {
        if (empty(session()->get('logged_in'))) {
            return redirect()->to(base_url('/login'));
        }
        if (!$this->esAdmin()) {
            return redirect()->to(base_url('/dashboard'))->with('error', 'Acceso restringido a administradores.');
        }
        return null;
    }

    public function index()
    {
        if ($redir = $this->denegarSiNoAdmin()) return $redir;

        $db = \Config\Database::connect();
        $cfg = $this->configModel->obtenerConfig(false);

        $data = [
            'total_usuarios'  => $this->userModel->countAllResults(),
            'total_recetas'   => $this->recetaModel->where('estado', 1)->countAllResults(),
            'total_alimentos' => $this->alimentoModel->where('estado', 1)->countAllResults(),
            'total_planes'    => (int) $db->table('planificador')->countAllResults(),
            'total_progreso'  => (int) $db->table('progreso_salud')->countAllResults(),
            'cfg'             => $cfg,
            'ultimos_usuarios'=> $this->userModel->orderBy('id', 'DESC')->findAll(6),
        ];

        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/admin_panel/dashboard', $data);
        echo view('layout/admin/footer');
    }

    public function usuarios()
    {
        if ($redir = $this->denegarSiNoAdmin()) return $redir;

        $data['usuarios'] = $this->userModel->orderBy('id', 'DESC')->findAll();
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/admin_panel/usuarios', $data);
        echo view('layout/admin/footer');
    }

    public function toggleUsuario($id)
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        $id = (int) $id;
        if ($id === (int) session()->get('id')) {
            return $this->response->setJSON(['ok' => false, 'message' => 'No puedes desactivar tu propia cuenta.']);
        }
        $u = $this->userModel->find($id);
        if (!$u) return $this->response->setJSON(['ok' => false, 'message' => 'Usuario no encontrado.']);
        $nuevo = ((int) ($u['estado'] ?? 1) === 1) ? 0 : 1;
        $this->userModel->update($id, ['estado' => $nuevo]);
        return $this->response->setJSON(['ok' => true, 'estado' => $nuevo, 'message' => $nuevo ? 'Usuario activado.' : 'Usuario desactivado.']);
    }

    public function cambiarRol($id)
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        $id = (int) $id;
        if ($id === (int) session()->get('id')) {
            return $this->response->setJSON(['ok' => false, 'message' => 'No puedes cambiar tu propio rol.']);
        }
        $u = $this->userModel->find($id);
        if (!$u) return $this->response->setJSON(['ok' => false, 'message' => 'Usuario no encontrado.']);
        $nuevoRol = (($u['rol'] ?? 'usuario') === 'admin') ? 'usuario' : 'admin';
        $this->userModel->update($id, ['rol' => $nuevoRol]);
        return $this->response->setJSON(['ok' => true, 'rol' => $nuevoRol, 'message' => 'Rol actualizado a ' . strtoupper($nuevoRol) . '.']);
    }

    public function resetPassword($id)
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        $u = $this->userModel->find((int) $id);
        if (!$u) return $this->response->setJSON(['ok' => false, 'message' => 'Usuario no encontrado.']);

        $nueva = trim((string) $this->request->getPost('nueva_password')) ?: '123456';
        $this->userModel->update((int) $id, ['password' => password_hash($nueva, PASSWORD_DEFAULT)]);

        $emailSent = false;
        if (!empty($u['email'])) {
            $mail = new NotificacionEmailService();
            $res = $mail->enviar(
                $u['email'],
                'Restablecimiento de contraseña — ' . (AppConfigModel::obtenerMarca()['nombre']),
                '<p>Hola <strong>' . htmlspecialchars((string) $u['nombre'], ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
                . '<p>Un administrador restableció tu contraseña de acceso:</p>'
                . '<div style="background:#f0fdf4;border:1px solid #bbf7d0;padding:12px 16px;border-radius:8px;margin:12px 0;">'
                . '<strong>Nueva contraseña temporal:</strong> <code>' . htmlspecialchars($nueva, ENT_QUOTES, 'UTF-8') . '</code></div>'
                . '<p>Te recomendamos cambiarla desde tu Perfil al iniciar sesión.</p>'
            );
            $emailSent = !empty($res['ok']);
        }

        return $this->response->setJSON([
            'ok' => true,
            'message' => 'Contraseña restablecida a "' . $nueva . '"' . ($emailSent ? ' y enviada al correo del usuario.' : '.'),
        ]);
    }

    public function configuracion()
    {
        if ($redir = $this->denegarSiNoAdmin()) return $redir;

        $data['cfg'] = $this->configModel->obtenerConfig(false);
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/admin_panel/configuracion', $data);
        echo view('layout/admin/footer');
    }

    public function guardarConfiguracion()
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);

        $input = [
            'nombre_app'      => $this->request->getPost('nombre_app'),
            'gemini_activo'   => $this->request->getPost('gemini_activo') ? 1 : 0,
            'gemini_modelo'   => $this->request->getPost('gemini_modelo'),
            'gemini_api_key'  => $this->request->getPost('gemini_api_key'),
            'email_activo'    => $this->request->getPost('email_activo') ? 1 : 0,
            'email_proveedor' => $this->request->getPost('email_proveedor'),
            'email_remitente' => $this->request->getPost('email_remitente'),
            'email_nombre'    => $this->request->getPost('email_nombre'),
            'email_api_key'   => $this->request->getPost('email_api_key'),
            'smtp_host'       => $this->request->getPost('smtp_host'),
            'smtp_port'       => $this->request->getPost('smtp_port'),
            'smtp_user'       => $this->request->getPost('smtp_user'),
            'smtp_pass'       => $this->request->getPost('smtp_pass'),
            'smtp_crypto'     => $this->request->getPost('smtp_crypto'),
        ];

        $logo = $this->request->getFile('logo');
        if ($logo && $logo->isValid() && !$logo->hasMoved()) {
            $ext = strtolower((string) $logo->getExtension());
            if (!in_array($ext, ['png', 'jpg', 'jpeg', 'webp', 'svg'], true)) {
                return $this->response->setJSON(['ok' => false, 'message' => 'Logo no válido (usa PNG, JPG, WEBP o SVG).']);
            }
            if ($logo->getSize() > 2 * 1024 * 1024) {
                return $this->response->setJSON(['ok' => false, 'message' => 'El logo no debe superar 2 MB.']);
            }
            $mime = $ext === 'svg' ? 'image/svg+xml' : ($logo->getMimeType() ?: 'image/png');
            $bytes = file_get_contents($logo->getTempName());
            if ($bytes !== false) {
                $input['logo_data'] = 'data:' . $mime . ';base64,' . base64_encode($bytes);
            }
        }

        $ok = $this->configModel->guardarConfig($input);
        return $this->response->setJSON([
            'ok' => $ok,
            'message' => $ok ? 'Configuración guardada y claves cifradas con AES-256.' : 'No se pudo guardar la configuración.',
        ]);
    }

    public function probarCorreo()
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        $destino = trim((string) $this->request->getPost('correo_prueba'));
        if (!filter_var($destino, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Ingresa un correo de destino válido.']);
        }
        $mail = new NotificacionEmailService();
        $res = $mail->enviar(
            $destino,
            'Correo de prueba — ' . (AppConfigModel::obtenerMarca()['nombre']),
            '<p>¡Excelente! Tu servicio de correo está correctamente configurado y funcionando en la plataforma nutricional.</p>'
        );
        return $this->response->setJSON($res);
    }

    public function recetas()
    {
        if ($redir = $this->denegarSiNoAdmin()) return $redir;

        $data['recetas'] = $this->recetaModel->orderBy('id', 'DESC')->findAll();
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/admin_panel/recetas', $data);
        echo view('layout/admin/footer');
    }

    public function guardarReceta()
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);

        $id = (int) $this->request->getPost('id');
        $titulo = trim((string) $this->request->getPost('titulo'));
        if ($titulo === '') {
            return $this->response->setJSON(['ok' => false, 'message' => 'El título de la receta es obligatorio.']);
        }

        $data = [
            'titulo'           => $titulo,
            'categoria'        => trim((string) $this->request->getPost('categoria')) ?: 'Almuerzo',
            'tipo_dieta'       => trim((string) $this->request->getPost('tipo_dieta')) ?: 'omnívora',
            'objetivo'         => trim((string) $this->request->getPost('objetivo')) ?: 'mantener salud',
            'calorias'         => max(0, (int) $this->request->getPost('calorias')),
            'proteinas'        => max(0, (float) $this->request->getPost('proteinas')),
            'carbohidratos'    => max(0, (float) $this->request->getPost('carbohidratos')),
            'grasas'           => max(0, (float) $this->request->getPost('grasas')),
            'tiempo_min'       => max(1, (int) $this->request->getPost('tiempo_min') ?: 20),
            'porciones'        => max(1, (int) $this->request->getPost('porciones') ?: 1),
            'ingredientes'     => trim((string) $this->request->getPost('ingredientes')),
            'preparacion'      => trim((string) $this->request->getPost('preparacion')),
            'alergenos'        => trim((string) $this->request->getPost('alergenos')),
            'apto_condiciones' => trim((string) $this->request->getPost('apto_condiciones')) ?: 'diabetes,hipertension,asma',
            'estado'           => 1,
        ];

        $eliminarImagen = $this->request->getPost('eliminar_imagen') === '1';
        $img = $this->request->getFile('imagen');
        if ($img && $img->isValid() && !$img->hasMoved() && $img->getSize() <= 3 * 1024 * 1024) {
            $mime = $img->getMimeType() ?: 'image/jpeg';
            $bytes = file_get_contents($img->getTempName());
            if ($bytes !== false) {
                $data['imagen_url'] = 'data:' . $mime . ';base64,' . base64_encode($bytes);
            }
        } elseif ($eliminarImagen && $id > 0) {
            $data['imagen_url'] = null;
        }

        $eliminarCrudo = $this->request->getPost('eliminar_imagen_crudo') === '1';
        $imgCrudo = $this->request->getFile('imagen_crudo');
        if ($imgCrudo && $imgCrudo->isValid() && !$imgCrudo->hasMoved() && $imgCrudo->getSize() <= 3 * 1024 * 1024) {
            $mime2 = $imgCrudo->getMimeType() ?: 'image/jpeg';
            $bytes2 = file_get_contents($imgCrudo->getTempName());
            if ($bytes2 !== false) {
                $data['imagen_crudo_url'] = 'data:' . $mime2 . ';base64,' . base64_encode($bytes2);
            }
        } elseif ($eliminarCrudo && $id > 0) {
            $data['imagen_crudo_url'] = null;
        }

        if ($id > 0) {
            $this->recetaModel->update($id, $data);
            return $this->response->setJSON(['ok' => true, 'message' => 'Receta actualizada correctamente.']);
        }
        $this->recetaModel->insert($data);
        return $this->response->setJSON(['ok' => true, 'message' => 'Receta creada correctamente.']);
    }

    public function eliminarReceta($id)
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        $this->recetaModel->delete((int) $id);
        return $this->response->setJSON(['ok' => true, 'message' => 'Receta eliminada.']);
    }

    public function alimentos()
    {
        if ($redir = $this->denegarSiNoAdmin()) return $redir;

        $data['alimentos'] = $this->alimentoModel->orderBy('nombre', 'ASC')->findAll();
        echo view('layout/admin/header');
        echo view('layout/admin/navbar');
        echo view('layout/admin/sidebar');
        echo view('layout/admin_panel/alimentos', $data);
        echo view('layout/admin/footer');
    }

    public function guardarAlimento()
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);

        $id = (int) $this->request->getPost('id');
        $nombre = trim((string) $this->request->getPost('nombre'));
        if ($nombre === '') {
            return $this->response->setJSON(['ok' => false, 'message' => 'El nombre del alimento es obligatorio.']);
        }

        $data = [
            'nombre'        => $nombre,
            'categoria'     => trim((string) $this->request->getPost('categoria')) ?: 'General',
            'porcion_g'     => max(1, (int) $this->request->getPost('porcion_g') ?: 100),
            'calorias'      => max(0, (float) $this->request->getPost('calorias')),
            'proteinas'     => max(0, (float) $this->request->getPost('proteinas')),
            'carbohidratos' => max(0, (float) $this->request->getPost('carbohidratos')),
            'grasas'        => max(0, (float) $this->request->getPost('grasas')),
            'fibra'         => max(0, (float) $this->request->getPost('fibra')),
            'estado'        => 1,
        ];

        $imgAl = $this->request->getFile('imagen');
        if ($imgAl && $imgAl->isValid() && !$imgAl->hasMoved() && $imgAl->getSize() <= 3 * 1024 * 1024) {
            $mimeA = $imgAl->getMimeType() ?: 'image/jpeg';
            $bytesA = file_get_contents($imgAl->getTempName());
            if ($bytesA !== false) {
                $data['imagen_url'] = 'data:' . $mimeA . ';base64,' . base64_encode($bytesA);
            }
        } elseif ($id <= 0) {
            $data['imagen_url'] = AlimentoLocalModel::imagenPorDefecto($data['nombre'], $data['categoria']);
        }

        if ($id > 0) {
            $this->alimentoModel->update($id, $data);
            return $this->response->setJSON(['ok' => true, 'message' => 'Alimento actualizado correctamente.']);
        }
        $this->alimentoModel->insert($data);
        return $this->response->setJSON(['ok' => true, 'message' => 'Alimento agregado al catálogo.']);
    }

    public function eliminarAlimento($id)
    {
        if (!$this->esAdmin()) return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        $this->alimentoModel->delete((int) $id);
        return $this->response->setJSON(['ok' => true, 'message' => 'Alimento eliminado.']);
    }
}
