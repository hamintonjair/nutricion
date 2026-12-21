<?php $marcaApp = \App\Models\AppConfigModel::obtenerMarca(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($marcaApp['nombre']); ?> | Iniciar Sesión</title>
    <link rel="icon" type="image/svg+xml" href="<?= !empty($marcaApp['logo']) ? esc($marcaApp['logo']) : base_url('assets/img/favicon.svg?v=2'); ?>">
    <link rel="shortcut icon" href="<?= !empty($marcaApp['logo']) ? esc($marcaApp['logo']) : base_url('assets/img/favicon.svg?v=2'); ?>">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #064e3b 0%, #0f766e 50%, #10b981 100%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .login-main {
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .login-shell {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
            display: flex;
            flex-wrap: wrap;
        }
        .login-brand-col {
            flex: 1 1 42%;
            background: linear-gradient(155deg, #0f766e 0%, #065f46 100%);
            color: #ffffff;
            padding: 42px 34px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-form-col {
            flex: 1 1 58%;
            padding: 40px 38px;
            background: #ffffff;
        }
        .demo-pill {
            cursor: pointer;
            border: 1.5px solid #d1fae5;
            background: #f0fdf4;
            color: #065f46;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: 600;
            transition: all .2s;
            flex: 1;
            text-align: center;
        }
        .demo-pill.active, .demo-pill:hover {
            background: #0f766e;
            color: #ffffff;
            border-color: #0f766e;
        }
        .login-footer {
            margin-top: auto;
            width: 100%;
            text-align: center;
            padding: 16px;
            background: rgba(6, 78, 59, 0.35);
            color: rgba(255, 255, 255, 0.92);
            font-size: 13px;
        }
        .login-footer a { color: #ffffff; font-weight: 700; text-decoration: underline; }
    </style>
</head>
<body>
    <main class="login-main">
        <div class="login-shell">
            <div class="login-brand-col">
                <div class="mb-4">
                    <?php if (!empty($marcaApp['logo'])): ?>
                        <img src="<?= esc($marcaApp['logo']); ?>" alt="Logo" style="max-height:64px;max-width:210px;background:#fff;padding:8px 14px;border-radius:12px;">
                    <?php else: ?>
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width:58px;height:58px;background:rgba(255,255,255,0.18);">
                            <i class="fas fa-leaf fa-2x text-white"></i>
                        </div>
                        <h3 class="font-weight-bold mb-0"><?= esc($marcaApp['nombre']); ?></h3>
                    <?php endif; ?>
                </div>
                <h4 class="font-weight-bold mb-3">Planificación Nutricional Inteligente</h4>
                <p class="small mb-4" style="opacity:0.9;line-height:1.6;">
                    Controla tus metas de calorías y macronutrientes, organiza tu menú semanal, explora recetas saludables y mide tu progreso corporal en un solo lugar.
                </p>
                <div class="small" style="opacity:0.92;">
                    <div class="mb-2"><i class="fas fa-check-circle mr-2 text-warning"></i>Catálogo de recetas y alimentos en español</div>
                    <div class="mb-2"><i class="fas fa-check-circle mr-2 text-warning"></i>Recomendaciones personalizadas e IMC</div>
                    <div><i class="fas fa-check-circle mr-2 text-warning"></i>Plan semanal exportable a PDF</div>
                </div>
            </div>

            <div class="login-form-col">
                <h3 class="font-weight-bold text-dark mb-1">Iniciar Sesión</h3>
                <p class="text-muted small mb-3">Selecciona un perfil demo o ingresa tus credenciales</p>

                <div class="d-flex mb-3" style="gap:10px;">
                    <button type="button" class="demo-pill active" id="btnDemoAdmin" onclick="seleccionarDemo('admin')">
                        <i class="fas fa-shield-alt mr-1"></i> Admin Demo
                    </button>
                    <button type="button" class="demo-pill" id="btnDemoUser" onclick="seleccionarDemo('usuario')">
                        <i class="fas fa-user mr-1"></i> Usuario Demo
                    </button>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')); ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger py-2 small"><?= esc(session()->getFlashdata('error')); ?></div>
                <?php endif; ?>

                <form id="login-form" action="<?= base_url('login/authenticate'); ?>" method="post">
                    <div class="form-group">
                        <label class="small font-weight-bold text-muted">Correo electrónico</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text bg-light"><i class="fas fa-envelope text-success"></i></span></div>
                            <input class="form-control" type="email" name="email" id="login_email" value="admin@nutricion.com" placeholder="tu@correo.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-bold text-muted">Contraseña</label>
                        <div class="input-group">
                            <div class="input-group-prepend"><span class="input-group-text bg-light"><i class="fas fa-lock text-success"></i></span></div>
                            <input class="form-control" type="password" name="password" id="login_password" value="123456" placeholder="••••••••" required>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-outline-secondary" onclick="togglePassLogin()" title="Mostrar / ocultar contraseña">
                                    <i class="fas fa-eye" id="icoPassLogin"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <small class="text-muted">Demo: <code>admin@nutricion.com</code> / <code>123456</code></small>
                        <a href="javascript:;" class="small font-weight-bold" style="color:#0f766e;" data-toggle="modal" data-target="#modalRecuperar">¿Olvidaste tu contraseña?</a>
                    </div>

                    <button class="btn btn-success btn-block py-2 font-weight-bold" type="submit" style="background:#0f766e;border-color:#0f766e;">
                        <i class="fas fa-sign-in-alt mr-1"></i> Ingresar
                    </button>

                    <div class="text-center mt-3 small">
                        ¿No tienes cuenta?
                        <a href="<?= base_url('registro'); ?>" class="font-weight-bold" style="color:#0f766e;">Crear cuenta gratis</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <!-- Modal Recuperar Contraseña -->
    <div class="modal fade" id="modalRecuperar" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" style="background:#0f766e;">
                    <h5 class="modal-title font-weight-bold"><i class="fas fa-key mr-2"></i>Recuperar Contraseña</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Ingresa el correo registrado en tu cuenta y te enviaremos una contraseña temporal.</p>
                    <form id="frmRecuperarPass">
                        <div class="form-group">
                            <input type="email" class="form-control" name="email" placeholder="tu@correo.com" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-block font-weight-bold" id="btnEnviarRec">Enviar contraseña temporal</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="login-footer">
        Copyright &copy; <?= date('Y'); ?> <?= esc($marcaApp['nombre']); ?> — Todos los derechos reservados &bull;
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer">Developer Jojama — Visite mi página web</a>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        function seleccionarDemo(tipo) {
            document.getElementById('btnDemoAdmin').classList.toggle('active', tipo === 'admin');
            document.getElementById('btnDemoUser').classList.toggle('active', tipo === 'usuario');
            document.getElementById('login_email').value = tipo === 'admin' ? 'admin@nutricion.com' : 'demo@nutricion.com';
            document.getElementById('login_password').value = '123456';
        }
        function togglePassLogin() {
            const inp = document.getElementById('login_password');
            const ico = document.getElementById('icoPassLogin');
            if (inp.type === 'password') {
                inp.type = 'text';
                ico.className = 'fas fa-eye-slash';
            } else {
                inp.type = 'password';
                ico.className = 'fas fa-eye';
            }
        }
        document.getElementById('frmRecuperarPass').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnEnviarRec');
            btn.disabled = true;
            fetch('<?= base_url('login/recuperar'); ?>', { method: 'POST', body: new FormData(this) })
                .then(r => r.json())
                .then(res => {
                    $('#modalRecuperar').modal('hide');
                    Swal.fire(res.ok ? '¡Enviado!' : 'Aviso', res.message, res.ok ? 'success' : 'warning');
                })
                .catch(() => Swal.fire('Error', 'No se pudo procesar la solicitud.', 'error'))
                .finally(() => { btn.disabled = false; });
        });
    </script>
</body>
</html>
