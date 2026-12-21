<!-- START SIDEBAR-->
<nav class="page-sidebar" id="sidebar">
    <div id="sidebar-collapse">
        <div class="admin-block d-flex align-items-center">
            <div>
                <img src="<?= base_url('assets/img/admin-avatar.png'); ?>" width="42px" style="border-radius:50%;border:2px solid rgba(255,255,255,0.35);" />
            </div>
            <div class="admin-info">
                <div class="font-strong" style="font-size:13.5px;"><?= esc(session()->get('nombre')); ?></div>
                <small style="color:#99f6e4;"><?= session()->get('rol') === 'admin' ? 'Administrador' : esc(session()->get('apellidos')); ?></small>
            </div>
        </div>

        <ul class="side-menu metismenu">
            <?php if (session()->get('rol') === 'admin'): ?>
                <li class="heading">ADMINISTRACIÓN</li>
                <li>
                    <a href="<?= base_url('admin'); ?>"><i class="sidebar-item-icon fas fa-tachometer-alt"></i>
                        <span class="nav-label">Panel Admin</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/usuarios'); ?>"><i class="sidebar-item-icon fas fa-users-cog"></i>
                        <span class="nav-label">Usuarios</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/recetas'); ?>"><i class="sidebar-item-icon fas fa-book-open"></i>
                        <span class="nav-label">Catálogo Recetas</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/alimentos'); ?>"><i class="sidebar-item-icon fas fa-apple-alt"></i>
                        <span class="nav-label">Catálogo Alimentos</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/configuracion'); ?>"><i class="sidebar-item-icon fas fa-sliders-h"></i>
                        <span class="nav-label">APIs, Correo &amp; Logo</span>
                    </a>
                </li>
            <?php endif; ?>

            <li class="heading">MI NUTRICIÓN</li>
            <li>
                <a href="<?= base_url('dashboard'); ?>"><i class="sidebar-item-icon fas fa-home"></i>
                    <span class="nav-label">Mi Dashboard</span>
                </a>
            </li>
            <li>
                <a href="javascript:;"><i class="sidebar-item-icon fa fa-user"></i>
                    <span class="nav-label">Perfil y Progreso</span><i class="fa fa-angle-left arrow"></i></a>
                <ul class="nav-2-level collapse">
                    <li><a href="<?= base_url('perfil'); ?>">Gestión de Perfil &amp; IMC</a></li>
                    <li><a href="<?= base_url('seguimiento'); ?>">Registrar Progreso</a></li>
                    <li><a href="<?= base_url('progreso'); ?>">Gráficos de Progreso</a></li>
                </ul>
            </li>
            <li>
                <a href="javascript:;"><i class="sidebar-item-icon fa fa-calendar"></i>
                    <span class="nav-label">Planificación</span><i class="fa fa-angle-left arrow"></i></a>
                <ul class="nav-2-level collapse">
                    <li><a href="<?= base_url('planificar-comidas'); ?>">Planificador Semanal</a></li>
                    <li><a href="<?= base_url('recetas-recomendaciones'); ?>">Según mi Perfil</a></li>
                    <li><a href="<?= base_url('recetas-recomendaciones-objetivos'); ?>">Según mis Objetivos</a></li>
                    <li><a href="<?= base_url('sugerencias-ia'); ?>">Recomendaciones IA</a></li>
                </ul>
            </li>
            <li>
                <a href="<?= base_url('recetas-basadas-a-la-planificacion'); ?>"><i class="sidebar-item-icon fas fa-utensils"></i>
                    <span class="nav-label">Recetario Saludable</span>
                </a>
            </li>
            <li>
                <a href="javascript:;"><i class="sidebar-item-icon fa fa-info-circle"></i>
                    <span class="nav-label">Nutrición</span><i class="fa fa-angle-left arrow"></i></a>
                <ul class="nav-2-level collapse">
                    <li><a href="<?= base_url('informacion-nutricional'); ?>">Tabla de Alimentos</a></li>
                    <li><a href="<?= base_url('calculadora-nutricional'); ?>">Calculadora Nutricional</a></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
<!-- END SIDEBAR-->
