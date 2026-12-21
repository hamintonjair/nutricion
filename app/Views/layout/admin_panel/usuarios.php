<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-users-cog mr-2"></i>Gestión de Usuarios</h3>
                <p class="mb-0" style="opacity:0.9;">Administra cuentas registradas, roles (Administrador / Usuario), estado de acceso y restablecimiento de contraseñas</p>
            </div>
            <a href="<?= base_url('admin'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-arrow-left mr-1"></i> Volver al Panel
            </a>
        </div>

        <div class="card nutri-card mb-3">
            <div class="card-body py-3">
                <div class="row align-items-end">
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Filtrar por Rol</label>
                        <select id="filUsrRol" class="form-control form-control-sm">
                            <option value="">Todos los roles</option>
                            <option value="ADMIN">Administrador</option>
                            <option value="USUARIO">Usuario</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Filtrar por Estado</label>
                        <select id="filUsrEst" class="form-control form-control-sm">
                            <option value="">Todos</option>
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-4 text-md-right">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="limpiarFiltrosUsuarios()">
                            <i class="fas fa-times mr-1"></i> Quitar filtros
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card nutri-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle" id="tblAdminUsuarios">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Nombre / Correo</th>
                                <th>Perfil Nutricional</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $u):
                                $esYo = ((int) $u['id'] === (int) session()->get('id'));
                                $activo = (int) ($u['estado'] ?? 1) === 1;
                                $rol = strtolower((string) ($u['rol'] ?? 'usuario'));
                            ?>
                                <tr>
                                    <td><?= (int) $u['id']; ?></td>
                                    <td>
                                        <div class="font-weight-bold"><?= esc(trim(($u['nombre'] ?? '') . ' ' . ($u['apellidos'] ?? ''))); ?></div>
                                        <small class="text-muted"><?= esc($u['email']); ?></small>
                                    </td>
                                    <td class="small">
                                        <strong>Objetivo:</strong> <?= esc($u['objetivo_salud'] ?: '—'); ?><br>
                                        <strong>Dieta:</strong> <?= esc($u['tipo_dieta'] ?: '—'); ?> &bull;
                                        <strong>Meta:</strong> <?= (int) ($u['calorias_diarias'] ?? 0); ?> kcal
                                    </td>
                                    <td>
                                        <span class="badge <?= $rol === 'admin' ? 'badge-success' : 'badge-info'; ?> px-2 py-1">
                                            <?= strtoupper($rol); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge <?= $activo ? 'badge-success' : 'badge-danger'; ?> px-2 py-1">
                                            <?= $activo ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <?php if (!$esYo): ?>
                                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="cambiarRolUsuario(<?= (int) $u['id']; ?>)" title="Cambiar entre Admin y Usuario">
                                                <i class="fas fa-user-shield"></i> Rol
                                            </button>
                                            <button type="button" class="btn btn-sm <?= $activo ? 'btn-outline-danger' : 'btn-outline-success'; ?>" onclick="toggleEstadoUsuario(<?= (int) $u['id']; ?>)" title="Activar / Desactivar cuenta">
                                                <i class="fas <?= $activo ? 'fa-ban' : 'fa-check'; ?>"></i>
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-sm btn-warning" onclick="resetPassUsuario(<?= (int) $u['id']; ?>, '<?= esc($u['email'], 'js'); ?>')" title="Restablecer contraseña">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <footer class="nutri-footer d-flex justify-content-between flex-wrap">
        <span>Copyright &copy; <?= date('Y'); ?> <?= esc(\App\Models\AppConfigModel::obtenerMarca()['nombre']); ?> — Todos los derechos reservados</span>
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="font-weight-bold" style="color:#0f766e;">Developer Jojama — Visite mi página web</a>
    </footer>
</div>

<script>
function toggleEstadoUsuario(id) {
    fetch('<?= base_url('admin/usuarios/toggle/'); ?>' + id, { method: 'POST' })
        .then(r => r.json())
        .then(res => Swal.fire(res.ok ? 'Actualizado' : 'Aviso', res.message, res.ok ? 'success' : 'warning').then(() => { if (res.ok) location.reload(); }));
}
function cambiarRolUsuario(id) {
    fetch('<?= base_url('admin/usuarios/rol/'); ?>' + id, { method: 'POST' })
        .then(r => r.json())
        .then(res => Swal.fire(res.ok ? 'Rol actualizado' : 'Aviso', res.message, res.ok ? 'success' : 'warning').then(() => { if (res.ok) location.reload(); }));
}
function resetPassUsuario(id, email) {
    Swal.fire({
        title: 'Restablecer contraseña',
        text: 'Ingresa la nueva contraseña temporal para ' + email,
        input: 'text',
        inputValue: '123456',
        showCancelButton: true,
        confirmButtonText: 'Restablecer',
        cancelButtonText: 'Cancelar'
    }).then(result => {
        if (!result.isConfirmed) return;
        const fd = new FormData();
        fd.append('nueva_password', result.value || '123456');
        fetch('<?= base_url('admin/usuarios/reset-password/'); ?>' + id, { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => Swal.fire(res.ok ? 'Listo' : 'Error', res.message, res.ok ? 'success' : 'error'));
    });
}
let dtUsuarios = null;
function limpiarFiltrosUsuarios() {
    document.getElementById('filUsrRol').value = '';
    document.getElementById('filUsrEst').value = '';
    if (dtUsuarios) dtUsuarios.search('').columns().search('').draw();
}
document.addEventListener('DOMContentLoaded', function() {
    dtUsuarios = $('#tblAdminUsuarios').DataTable({
        pageLength: 10,
        order: [[0, 'desc']],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.12.1/i18n/es-ES.json' }
    });
    document.getElementById('filUsrRol').addEventListener('change', function() {
        dtUsuarios.column(3).search(this.value).draw();
    });
    document.getElementById('filUsrEst').addEventListener('change', function() {
        dtUsuarios.column(4).search(this.value).draw();
    });
});
</script>
