<?php $marcaApp = \App\Models\AppConfigModel::obtenerMarca(); ?>
<body class="fixed-navbar">
    <div class="page-wrapper">
        <!-- START HEADER-->
        <header class="header">
            <div class="page-brand">
                <a class="link d-flex align-items-center" href="<?= base_url(session()->get('rol') === 'admin' ? 'admin' : 'dashboard'); ?>" style="gap:8px;">
                    <?php if (!empty($marcaApp['logo'])): ?>
                        <img src="<?= esc($marcaApp['logo']); ?>" alt="Logo" style="max-height:34px;max-width:140px;border-radius:6px;background:#fff;padding:2px 6px;">
                    <?php else: ?>
                        <i class="fas fa-leaf text-white"></i>
                        <span class="brand font-weight-bold" style="font-size:16px;"><?= esc($marcaApp['nombre']); ?></span>
                    <?php endif; ?>
                </a>
            </div>
            <div class="flexbox flex-1">
                <!-- START TOP-LEFT TOOLBAR-->
                <ul class="nav navbar-toolbar">
                    <li>
                        <a class="nav-link sidebar-toggler js-sidebar-toggler" title="Mostrar / ocultar menú"><i class="ti-menu"></i></a>
                    </li>
                </ul>
                <!-- END TOP-LEFT TOOLBAR-->
                <!-- START TOP-RIGHT TOOLBAR-->
                <ul class="nav navbar-toolbar">
                    <?php if (session()->get('rol') === 'admin'): ?>
                        <li class="mr-2">
                            <span class="badge badge-success px-2 py-1" style="background:#0f766e;"><i class="fas fa-shield-alt mr-1"></i>Admin</span>
                        </li>
                    <?php endif; ?>
                    <li class="dropdown dropdown-user">
                        <a class="nav-link dropdown-toggle link" data-toggle="dropdown">
                            <img src="<?= base_url('assets/img/admin-avatar.png'); ?>" alt="Avatar" />
                            <span></span><?= esc(session()->get('nombre')); ?><i class="fa fa-angle-down m-l-5"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="<?= base_url('perfil'); ?>"><i class="fa fa-user mr-2"></i>Mi Perfil</a>
                            <?php if (session()->get('rol') === 'admin'): ?>
                                <a class="dropdown-item" href="<?= base_url('admin/configuracion'); ?>"><i class="fa fa-cog mr-2"></i>Configuración</a>
                            <?php endif; ?>
                            <li class="dropdown-divider"></li>
                            <a class="dropdown-item text-danger" href="<?= base_url('logout'); ?>"><i class="fa fa-power-off mr-2"></i>Cerrar Sesión</a>
                        </ul>
                    </li>
                </ul>
                <!-- END TOP-RIGHT TOOLBAR-->
            </div>
        </header>
