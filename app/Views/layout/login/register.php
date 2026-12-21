<?php $marcaApp = \App\Models\AppConfigModel::obtenerMarca(); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($marcaApp['nombre']); ?> | Crear Cuenta</title>
    <link rel="icon" type="image/svg+xml" href="<?= !empty($marcaApp['logo']) ? esc($marcaApp['logo']) : base_url('assets/img/favicon.svg?v=2'); ?>">
    <link rel="shortcut icon" href="<?= !empty($marcaApp['logo']) ? esc($marcaApp['logo']) : base_url('assets/img/favicon.svg?v=2'); ?>">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            background: linear-gradient(135deg, #064e3b 0%, #0f766e 50%, #10b981 100%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .reg-main {
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 16px;
        }
        .reg-shell {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
            display: flex;
            flex-wrap: wrap;
        }
        .reg-brand-col {
            flex: 1 1 40%;
            background: linear-gradient(155deg, #0f766e 0%, #065f46 100%);
            color: #ffffff;
            padding: 42px 34px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .reg-form-col {
            flex: 1 1 60%;
            padding: 36px 38px;
            background: #ffffff;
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
    <main class="reg-main">
        <div class="reg-shell">
            <div class="reg-brand-col">
                <div class="mb-4">
                    <?php if (!empty($marcaApp['logo'])): ?>
                        <img src="<?= esc($marcaApp['logo']); ?>" alt="Logo" style="max-height:60px;max-width:200px;background:#fff;padding:8px 14px;border-radius:12px;">
                    <?php else: ?>
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width:54px;height:54px;background:rgba(255,255,255,0.18);">
                            <i class="fas fa-leaf fa-2x text-white"></i>
                        </div>
                        <h3 class="font-weight-bold mb-0"><?= esc($marcaApp['nombre']); ?></h3>
                    <?php endif; ?>
                </div>
                <h4 class="font-weight-bold mb-3">Comienza tu Plan Saludable</h4>
                <p class="small mb-0" style="opacity:0.9;line-height:1.6;">
                    Crea tu cuenta gratuita para calcular tu IMC y macronutrientes, explorar más de 50 recetas colombianas saludables y llevar el seguimiento gráfico de tu progreso.
                </p>
            </div>

            <div class="reg-form-col">
                <h3 class="font-weight-bold text-dark mb-1">Crear Cuenta</h3>
                <p class="text-muted small mb-3">Completa tus datos básicos para empezar</p>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('success')); ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger py-2 small">
                        <ul class="mb-0 pl-3">
                            <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
                                <li><?= esc($err); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('registro/guardarRegistro'); ?>" method="post">
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-muted">Nombre *</label>
                            <input class="form-control" type="text" name="name" placeholder="Tu nombre" value="<?= old('name'); ?>" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-muted">Apellidos *</label>
                            <input class="form-control" type="text" name="apellidos" placeholder="Tus apellidos" value="<?= old('apellidos'); ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="small font-weight-bold text-muted">Correo electrónico *</label>
                        <input class="form-control" type="email" name="email" placeholder="tu@correo.com" value="<?= old('email'); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-muted">Contraseña (mín. 6) *</label>
                            <input class="form-control" type="password" name="password" placeholder="••••••••" minlength="6" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold text-muted">Confirmar contraseña *</label>
                            <input class="form-control" type="password" name="password_confirmation" placeholder="••••••••" minlength="6" required>
                        </div>
                    </div>
                    <button class="btn btn-success btn-block py-2 font-weight-bold" type="submit" style="background:#0f766e;border-color:#0f766e;">
                        <i class="fas fa-user-plus mr-1"></i> Registrarme
                    </button>
                    <div class="text-center mt-3 small">
                        ¿Ya tienes cuenta?
                        <a href="<?= base_url('login'); ?>" class="font-weight-bold" style="color:#0f766e;">Inicia sesión aquí</a>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="login-footer">
        Copyright &copy; <?= date('Y'); ?> <?= esc($marcaApp['nombre']); ?> — Todos los derechos reservados &bull;
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer">Developer Jojama — Visite mi página web</a>
    </footer>
</body>
</html>
