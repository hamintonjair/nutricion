<?php
$pesoU = (float) ($user['peso'] ?? 0);
$altM = ((float) ($user['altura'] ?? 0)) / 100;
$imcActual = ($pesoU > 0 && $altM > 0) ? round($pesoU / ($altM * $altM), 1) : null;
$catImc = $imcActual === null ? 'Completa tu peso y altura' : ($imcActual < 18.5 ? 'Bajo peso' : ($imcActual < 25 ? 'Peso saludable' : ($imcActual < 30 ? 'Sobrepeso' : 'Obesidad')));
?>
<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-user-circle mr-2"></i>Mi Perfil Nutricional</h3>
                <p class="mb-0" style="opacity:0.9;">Actualiza tus datos físicos, calcula tu IMC y ajusta tus preferencias alimentarias</p>
            </div>
            <?php if ($imcActual !== null): ?>
                <div class="bg-white text-dark rounded px-3 py-2 mt-2 mt-md-0 shadow-sm">
                    <small class="text-muted d-block" style="line-height:1;">IMC Actual</small>
                    <strong style="color:#0f766e;font-size:1.15rem;"><?= $imcActual; ?></strong>
                    <small class="text-muted ml-1">(<?= $catImc; ?>)</small>
                </div>
            <?php endif; ?>
        </div>

        <?php if (session()->getFlashdata('message')): ?>
            <div class="alert alert-success py-2 small"><?= esc(session()->getFlashdata('message')); ?></div>
        <?php endif; ?>

        <form action="<?= base_url('perfil/actualizar'); ?>" method="post">
            <div class="row">
                <!-- Tarjeta 1: Cuenta y Acceso -->
                <div class="col-lg-6 mb-4">
                    <div class="card nutri-card h-100">
                        <div class="card-header bg-white font-weight-bold"><i class="fas fa-id-card mr-2 text-success"></i>Datos de Cuenta</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label class="small font-weight-bold">Nombre *</label>
                                    <input type="text" class="form-control" name="nombre" value="<?= esc($user['nombre']); ?>" required>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label class="small font-weight-bold">Apellidos *</label>
                                    <input type="text" class="form-control" name="apellidos" value="<?= esc($user['apellidos']); ?>" required>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="small font-weight-bold">Correo Electrónico *</label>
                                <input type="email" class="form-control" name="email" value="<?= esc($user['email']); ?>" required>
                            </div>
                            <div class="form-group mb-0">
                                <label class="small font-weight-bold">Cambiar Contraseña <span class="text-muted font-weight-normal">(opcional)</span></label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="perfil_pass" name="password" placeholder="Déjalo vacío si no deseas cambiarla">
                                    <div class="input-group-append">
                                        <button type="button" class="btn btn-outline-secondary" onclick="const i=document.getElementById('perfil_pass');i.type=i.type==='password'?'text':'password';">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 2: Datos Físicos y Metas -->
                <div class="col-lg-6 mb-4">
                    <div class="card nutri-card h-100">
                        <div class="card-header bg-white font-weight-bold d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-heartbeat mr-2 text-primary"></i>Datos Físicos &amp; Objetivo</span>
                            <button type="button" class="btn btn-sm btn-success font-weight-bold" onclick="calcularImcYMacros()">
                                <i class="fas fa-magic mr-1"></i> Calcular Macros
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="small font-weight-bold">Edad *</label>
                                    <input type="number" class="form-control" id="edad" name="edad" value="<?= esc($user['edad']); ?>" min="12" max="100" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="small font-weight-bold">Peso (kg) *</label>
                                    <input type="number" step="0.1" class="form-control" id="peso" name="peso" value="<?= esc($user['peso']); ?>" required>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="small font-weight-bold">Altura (cm) *</label>
                                    <input type="number" step="0.1" class="form-control" id="altura" name="altura" value="<?= esc($user['altura']); ?>" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label class="small font-weight-bold">Género</label>
                                    <select class="form-control" id="genero" name="genero" required>
                                        <option value="masculino" <?= $user['genero'] == 'masculino' ? 'selected' : ''; ?>>Masculino</option>
                                        <option value="femenino" <?= $user['genero'] == 'femenino' ? 'selected' : ''; ?>>Femenino</option>
                                        <option value="otro" <?= $user['genero'] == 'otro' ? 'selected' : ''; ?>>Otro</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="small font-weight-bold">Actividad Física</label>
                                    <select class="form-control" id="nivel_actividad" name="nivel_actividad" required>
                                        <option value="bajo" <?= $user['nivel_actividad'] == 'bajo' ? 'selected' : ''; ?>>Sedentario / Bajo</option>
                                        <option value="moderado" <?= $user['nivel_actividad'] == 'moderado' ? 'selected' : ''; ?>>Moderado (3-4 días)</option>
                                        <option value="alto" <?= $user['nivel_actividad'] == 'alto' ? 'selected' : ''; ?>>Alto (5+ días)</option>
                                    </select>
                                </div>
                                <div class="col-md-4 form-group">
                                    <label class="small font-weight-bold">Objetivo Principal</label>
                                    <select class="form-control" id="objetivo_salud" name="objetivo_salud" required>
                                        <option value="bajar peso" <?= $user['objetivo_salud'] == 'bajar peso' ? 'selected' : ''; ?>>Bajar de Peso</option>
                                        <option value="aumentar musculo" <?= $user['objetivo_salud'] == 'aumentar musculo' ? 'selected' : ''; ?>>Aumentar Músculo</option>
                                        <option value="mantener salud" <?= $user['objetivo_salud'] == 'mantener salud' ? 'selected' : ''; ?>>Mantener Salud</option>
                                        <option value="otro" <?= $user['objetivo_salud'] == 'otro' ? 'selected' : ''; ?>>Otro</option>
                                    </select>
                                </div>
                            </div>
                            <div id="resumenImcPerfil" class="alert alert-success py-2 small mb-2" style="display:none;"></div>
                            <div class="row">
                                <div class="col-md-3 col-6 form-group mb-0"><label class="small">Kcal / día</label><input type="number" class="form-control form-control-sm" id="calorias_diarias" name="calorias_diarias" value="<?= esc($user['calorias_diarias']); ?>"></div>
                                <div class="col-md-3 col-6 form-group mb-0"><label class="small">Prot (g)</label><input type="number" class="form-control form-control-sm" id="proteinas_diarias" name="proteinas_diarias" value="<?= esc($user['proteinas_diarias']); ?>"></div>
                                <div class="col-md-3 col-6 form-group mb-0"><label class="small">Carbs (g)</label><input type="number" class="form-control form-control-sm" id="carbohidratos_diarios" name="carbohidratos_diarios" value="<?= esc($user['carbohidratos_diarios']); ?>"></div>
                                <div class="col-md-3 col-6 form-group mb-0"><label class="small">Grasas (g)</label><input type="number" class="form-control form-control-sm" id="grasas_diarias" name="grasas_diarias" value="<?= esc($user['grasas_diarias']); ?>"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 3: Preferencias Alimentarias y Salud -->
                <div class="col-lg-12 mb-4">
                    <div class="card nutri-card">
                        <div class="card-header bg-white font-weight-bold"><i class="fas fa-leaf mr-2 text-success"></i>Tipo de Dieta y Restricciones (para filtrar tus recetas)</div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">Tipo de Dieta</label>
                                    <select class="form-control" name="tipo_dieta">
                                        <option value="omnívora" <?= $user['tipo_dieta'] == 'omnívora' ? 'selected' : ''; ?>>Omnívora (de todo)</option>
                                        <option value="sin_restricciones" <?= $user['tipo_dieta'] == 'sin_restricciones' ? 'selected' : ''; ?>>Sin restricciones</option>
                                        <option value="vegetariana" <?= $user['tipo_dieta'] == 'vegetariana' ? 'selected' : ''; ?>>Vegetariana</option>
                                        <option value="vegana" <?= $user['tipo_dieta'] == 'vegana' ? 'selected' : ''; ?>>Vegana</option>
                                        <option value="cetogenica" <?= $user['tipo_dieta'] == 'cetogenica' ? 'selected' : ''; ?>>Cetogénica (Keto)</option>
                                        <option value="otro" <?= $user['tipo_dieta'] == 'otro' ? 'selected' : ''; ?>>Otra</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">Condición Médica</label>
                                    <select class="form-control" name="condiciones_medicas">
                                        <option value="otro" <?= $user['condiciones_medicas'] == 'otro' ? 'selected' : ''; ?>>Ninguna / Otra</option>
                                        <option value="diabetes" <?= $user['condiciones_medicas'] == 'diabetes' ? 'selected' : ''; ?>>Diabetes</option>
                                        <option value="hipertension" <?= $user['condiciones_medicas'] == 'hipertension' ? 'selected' : ''; ?>>Hipertensión</option>
                                        <option value="asma" <?= $user['condiciones_medicas'] == 'asma' ? 'selected' : ''; ?>>Asma</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">Alergias</label>
                                    <select class="form-control" name="alergias">
                                        <option value="otro" <?= $user['alergias'] == 'otro' ? 'selected' : ''; ?>>Ninguna / Otra</option>
                                        <option value="mariscos" <?= $user['alergias'] == 'mariscos' ? 'selected' : ''; ?>>Mariscos</option>
                                        <option value="pollen" <?= $user['alergias'] == 'pollen' ? 'selected' : ''; ?>>Polen</option>
                                        <option value="penicilina" <?= $user['alergias'] == 'penicilina' ? 'selected' : ''; ?>>Penicilina</option>
                                    </select>
                                </div>
                                <div class="col-md-3 form-group">
                                    <label class="small font-weight-bold">Intolerancias</label>
                                    <select class="form-control" name="intolerancias">
                                        <option value="otro" <?= $user['intolerancias'] == 'otro' ? 'selected' : ''; ?>>Ninguna / Otra</option>
                                        <option value="lactosa" <?= $user['intolerancias'] == 'lactosa' ? 'selected' : ''; ?>>Lactosa</option>
                                        <option value="gluten" <?= $user['intolerancias'] == 'gluten' ? 'selected' : ''; ?>>Gluten</option>
                                        <option value="fructosa" <?= $user['intolerancias'] == 'fructosa' ? 'selected' : ''; ?>>Fructosa</option>
                                    </select>
                                </div>
                            </div>
                            <div class="text-right mt-2">
                                <button type="submit" class="btn btn-success font-weight-bold px-5" style="background:#0f766e;border-color:#0f766e;">
                                    <i class="fas fa-save mr-1"></i> Guardar Cambios del Perfil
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
function calcularImcYMacros() {
    const edad = parseFloat(document.getElementById('edad').value) || 28;
    const peso = parseFloat(document.getElementById('peso').value) || 70;
    const altura = parseFloat(document.getElementById('altura').value) || 170;
    const genero = document.getElementById('genero').value || 'masculino';
    const act = document.getElementById('nivel_actividad').value || 'moderado';
    const obj = document.getElementById('objetivo_salud').value || 'mantener salud';

    const imc = (peso / Math.pow(altura / 100, 2)).toFixed(1);
    const cat = imc < 18.5 ? 'Bajo peso' : (imc < 25 ? 'Peso saludable' : (imc < 30 ? 'Sobrepeso' : 'Obesidad'));
    const tmb = genero === 'femenino'
        ? (10 * peso) + (6.25 * altura) - (5 * edad) - 161
        : (10 * peso) + (6.25 * altura) - (5 * edad) + 5;
    const factor = act === 'alto' ? 1.725 : (act === 'bajo' ? 1.375 : 1.55);
    let cal = Math.round(tmb * factor);
    if (obj === 'bajar peso') cal = Math.max(1300, cal - 400);
    if (obj === 'aumentar musculo') cal += 300;
    const prot = Math.round(peso * (obj === 'aumentar musculo' ? 2.0 : 1.6));
    const gras = Math.round((cal * 0.27) / 9);
    const carb = Math.max(50, Math.round((cal - (prot * 4) - (gras * 9)) / 4));

    document.getElementById('calorias_diarias').value = cal;
    document.getElementById('proteinas_diarias').value = prot;
    document.getElementById('carbohidratos_diarios').value = carb;
    document.getElementById('grasas_diarias').value = gras;

    const box = document.getElementById('resumenImcPerfil');
    box.innerHTML = `<strong>IMC: ${imc} (${cat})</strong> &bull; Meta sugerida: <strong>${cal} kcal</strong> (P: ${prot}g | C: ${carb}g | G: ${gras}g). Haz clic en Guardar Cambios.`;
    box.style.display = 'block';
}
</script>
