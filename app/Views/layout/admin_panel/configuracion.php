<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-sliders-h mr-2"></i>Configuración de APIs, Correo y Marca</h3>
                <p class="mb-0" style="opacity:0.9;">Todas las claves API y contraseñas se almacenan cifradas con AES-256-CBC en la base de datos</p>
            </div>
            <a href="<?= base_url('admin'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-arrow-left mr-1"></i> Volver al Panel
            </a>
        </div>

        <form id="frmConfigApp" enctype="multipart/form-data">
            <div class="row">
                <!-- Marca y Logo -->
                <div class="col-lg-6 mb-4">
                    <div class="card nutri-card h-100">
                        <div class="card-header bg-white font-weight-bold"><i class="fas fa-paint-brush mr-2 text-success"></i>Marca y Logo de la Plataforma</div>
                        <div class="card-body">
                            <div class="form-group">
                                <label class="font-weight-bold">Nombre de la plataforma</label>
                                <input type="text" class="form-control" name="nombre_app" value="<?= esc($cfg['nombre_app']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Logo personalizado (PNG, JPG, WEBP o SVG, máx. 2 MB)</label>
                                <input type="file" class="form-control-file" name="logo" id="cfg_logo" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                                <small class="text-muted d-block mt-1">Se guarda en Base64 en la BD y se refleja en el login, barra superior y reportes PDF.</small>
                            </div>
                            <?php if (!empty($cfg['logo_data'])): ?>
                                <div class="mt-2 p-2 border rounded bg-light d-inline-block">
                                    <img src="<?= esc($cfg['logo_data']); ?>" alt="Logo actual" style="max-height:56px;">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- API Google Gemini -->
                <div class="col-lg-6 mb-4">
                    <div class="card nutri-card h-100">
                        <div class="card-header bg-white font-weight-bold"><i class="fas fa-robot mr-2 text-primary"></i>Inteligencia Artificial (Google Gemini — Opcional)</div>
                        <div class="card-body">
                            <div class="custom-control custom-switch mb-3">
                                <input type="checkbox" class="custom-control-input" id="gemini_activo" name="gemini_activo" value="1" <?= !empty($cfg['gemini_activo']) ? 'checked' : ''; ?>>
                                <label class="custom-control-label font-weight-bold" for="gemini_activo">Activar recomendaciones con API de Google Gemini</label>
                            </div>
                            <div class="alert alert-info small py-2">
                                Si está desactivada o sin API Key, la sección <strong>Recomendaciones IA</strong> utiliza automáticamente el <strong>Motor Nutricional Inteligente Local</strong> (cálculo de IMC, TMB, macros y menú semanal de tu catálogo propio) sin depender de servicios externos.
                            </div>
                            <div class="form-group">
                                <label class="font-weight-bold">Modelo Gemini</label>
                                <select class="form-control" name="gemini_modelo">
                                    <?php foreach (['gemini-2.0-flash', 'gemini-2.5-flash', 'gemini-1.5-flash'] as $mod): ?>
                                        <option value="<?= $mod; ?>" <?= ($cfg['gemini_modelo'] ?? '') === $mod ? 'selected' : ''; ?>><?= $mod; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group mb-0">
                                <label class="font-weight-bold">Gemini API Key (cifrada)</label>
                                <input type="password" class="form-control" name="gemini_api_key" placeholder="AIzaSy... (déjalo vacío para conservar la actual)">
                                <?php if (!empty($cfg['has_gemini_key'])): ?>
                                    <small class="text-success"><i class="fas fa-check-circle mr-1"></i>Clave guardada y cifrada en la BD.</small>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Correo Electrónico -->
                <div class="col-lg-12 mb-4">
                    <div class="card nutri-card">
                        <div class="card-header bg-white font-weight-bold"><i class="fas fa-envelope mr-2 text-warning"></i>Servicio de Correo Electrónico (Recuperación de Contraseña y Notificaciones)</div>
                        <div class="card-body">
                            <div class="custom-control custom-switch mb-3">
                                <input type="checkbox" class="custom-control-input" id="email_activo" name="email_activo" value="1" <?= !empty($cfg['email_activo']) ? 'checked' : ''; ?>>
                                <label class="custom-control-label font-weight-bold" for="email_activo">Activar envío de correos electrónicos</label>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold">Proveedor</label>
                                    <select class="form-control" name="email_proveedor" id="email_proveedor" onchange="toggleCamposCorreo()">
                                        <option value="brevo" <?= ($cfg['email_proveedor'] ?? '') === 'brevo' ? 'selected' : ''; ?>>Brevo API (Recomendado en Render)</option>
                                        <option value="resend" <?= ($cfg['email_proveedor'] ?? '') === 'resend' ? 'selected' : ''; ?>>Resend API</option>
                                        <option value="smtp" <?= ($cfg['email_proveedor'] ?? '') === 'smtp' ? 'selected' : ''; ?>>SMTP Tradicional</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold">Correo Remitente</label>
                                    <input type="email" class="form-control" name="email_remitente" value="<?= esc($cfg['email_remitente']); ?>" placeholder="notificaciones@tudominio.com">
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="font-weight-bold">Nombre Remitente</label>
                                    <input type="text" class="form-control" name="email_nombre" value="<?= esc($cfg['email_nombre']); ?>" placeholder="NutriPlan Pro">
                                </div>
                            </div>

                            <div id="bloque_api_correo" class="form-group">
                                <label class="font-weight-bold">API Key del proveedor (Brevo / Resend — cifrada)</label>
                                <input type="password" class="form-control" name="email_api_key" placeholder="xkeysib-... o re_... (déjalo vacío para conservar la actual)">
                                <?php if (!empty($cfg['has_email_key'])): ?>
                                    <small class="text-success"><i class="fas fa-check-circle mr-1"></i>API Key de correo guardada y cifrada.</small>
                                <?php endif; ?>
                            </div>

                            <div id="bloque_smtp_correo" style="display:none;">
                                <div class="row">
                                    <div class="col-md-4 form-group">
                                        <label>SMTP Host</label>
                                        <input type="text" class="form-control" name="smtp_host" value="<?= esc($cfg['smtp_host']); ?>" placeholder="smtp.gmail.com">
                                    </div>
                                    <div class="col-md-2 form-group">
                                        <label>Puerto</label>
                                        <input type="number" class="form-control" name="smtp_port" value="<?= (int) ($cfg['smtp_port'] ?: 587); ?>">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Usuario SMTP</label>
                                        <input type="text" class="form-control" name="smtp_user" value="<?= esc($cfg['smtp_user']); ?>">
                                    </div>
                                    <div class="col-md-3 form-group">
                                        <label>Contraseña SMTP</label>
                                        <input type="password" class="form-control" name="smtp_pass" placeholder="Déjalo vacío para conservar">
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 pt-3 border-top">
                                <div class="input-group" style="max-width:380px;">
                                    <input type="email" class="form-control form-control-sm" id="correo_prueba" placeholder="Correo para prueba...">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="enviarCorreoPrueba()">
                                            <i class="fas fa-paper-plane mr-1"></i> Probar Correo
                                        </button>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-success font-weight-bold px-4 mt-2 mt-md-0" id="btnGuardarCfg">
                                    <i class="fas fa-save mr-1"></i> Guardar Configuración
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <footer class="nutri-footer d-flex justify-content-between flex-wrap">
        <span>Copyright &copy; <?= date('Y'); ?> <?= esc(\App\Models\AppConfigModel::obtenerMarca()['nombre']); ?> — Todos los derechos reservados</span>
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="font-weight-bold" style="color:#0f766e;">Developer Jojama — Visite mi página web</a>
    </footer>
</div>

<script>
function toggleCamposCorreo() {
    const prov = document.getElementById('email_proveedor').value;
    document.getElementById('bloque_api_correo').style.display = prov === 'smtp' ? 'none' : 'block';
    document.getElementById('bloque_smtp_correo').style.display = prov === 'smtp' ? 'block' : 'none';
}
function enviarCorreoPrueba() {
    const correo = document.getElementById('correo_prueba').value.trim();
    if (!correo) return Swal.fire('Aviso', 'Ingresa un correo para la prueba.', 'warning');
    const fd = new FormData();
    fd.append('correo_prueba', correo);
    fetch('<?= base_url('admin/configuracion/probar-correo'); ?>', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(res => Swal.fire(res.ok ? '¡Correo enviado!' : 'Error', res.message, res.ok ? 'success' : 'error'));
}
document.addEventListener('DOMContentLoaded', function() {
    toggleCamposCorreo();
    document.getElementById('frmConfigApp').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnGuardarCfg');
        btn.disabled = true;
        fetch('<?= base_url('admin/configuracion/guardar'); ?>', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => {
                Swal.fire(res.ok ? '¡Guardado!' : 'Error', res.message, res.ok ? 'success' : 'error')
                    .then(() => { if (res.ok) location.reload(); });
            })
            .finally(() => { btn.disabled = false; });
    });
});
</script>
