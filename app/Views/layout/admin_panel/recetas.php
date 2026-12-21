<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-book-open mr-2"></i>Catálogo Propio de Recetas Saludables</h3>
                <p class="mb-0" style="opacity:0.9;">Recetario 100% administrable en español (sin depender de APIs externas como Edamam)</p>
            </div>
            <button type="button" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0" onclick="nuevaReceta()">
                <i class="fas fa-plus mr-1"></i> Nueva Receta
            </button>
        </div>

        <div class="card nutri-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle">
                        <thead class="thead-dark">
                            <tr>
                                <th>Receta</th>
                                <th>Categoría / Dieta</th>
                                <th>Objetivo</th>
                                <th>Macros (por porción)</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recetas as $r): ?>
                                <tr>
                                    <td>
                                        <div class="font-weight-bold"><?= esc($r['titulo']); ?></div>
                                        <small class="text-muted"><i class="far fa-clock mr-1"></i><?= (int) $r['tiempo_min']; ?> min &bull; Alérgenos: <?= esc($r['alergenos'] ?: 'Ninguno'); ?></small>
                                    </td>
                                    <td>
                                        <span class="badge badge-success"><?= esc($r['categoria']); ?></span>
                                        <span class="badge badge-info text-capitalize"><?= esc($r['tipo_dieta']); ?></span>
                                    </td>
                                    <td class="text-capitalize"><?= esc($r['objetivo']); ?></td>
                                    <td class="small text-nowrap">
                                        <strong><?= (int) $r['calorias']; ?> kcal</strong> &bull;
                                        P: <?= $r['proteinas']; ?>g &bull; C: <?= $r['carbohidratos']; ?>g &bull; G: <?= $r['grasas']; ?>g
                                    </td>
                                    <td class="text-nowrap">
                                        <button type="button" class="btn btn-sm btn-primary" onclick='editarReceta(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'><i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="eliminarReceta(<?= (int) $r['id']; ?>)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Crear / Editar Receta -->
    <div class="modal fade" id="modalReceta" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" style="background:linear-gradient(135deg,#0f766e 0%,#10b981 100%);">
                    <h5 class="modal-title font-weight-bold" id="rec_modal_title">Nueva Receta</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <form id="frmReceta" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="rec_id" value="0">
                        <div class="row">
                            <div class="col-md-8 form-group">
                                <label class="font-weight-bold">Título de la receta *</label>
                                <input type="text" class="form-control" name="titulo" id="rec_titulo" required>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Categoría</label>
                                <select class="form-control" name="categoria" id="rec_categoria">
                                    <option value="Desayuno">Desayuno</option>
                                    <option value="Almuerzo">Almuerzo</option>
                                    <option value="Cena">Cena</option>
                                    <option value="Snack">Snack</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Tipo de dieta</label>
                                <select class="form-control" name="tipo_dieta" id="rec_dieta">
                                    <option value="omnívora">Omnívora</option>
                                    <option value="vegetariana">Vegetariana</option>
                                    <option value="vegana">Vegana</option>
                                    <option value="cetogenica">Cetogénica</option>
                                    <option value="sin_restricciones">Sin restricciones</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Objetivo</label>
                                <select class="form-control" name="objetivo" id="rec_objetivo">
                                    <option value="bajar peso">Bajar peso</option>
                                    <option value="aumentar musculo">Aumentar músculo</option>
                                    <option value="mantener salud">Mantener salud</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold">Tiempo (min)</label>
                                <input type="number" class="form-control" name="tiempo_min" id="rec_tiempo" value="20" min="1">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label>Calorías (kcal)</label>
                                <input type="number" class="form-control" name="calorias" id="rec_cal" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Proteínas (g)</label>
                                <input type="number" step="0.1" class="form-control" name="proteinas" id="rec_prot" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Carbohidratos (g)</label>
                                <input type="number" step="0.1" class="form-control" name="carbohidratos" id="rec_carb" required>
                            </div>
                            <div class="col-md-3 form-group">
                                <label>Grasas (g)</label>
                                <input type="number" step="0.1" class="form-control" name="grasas" id="rec_gras" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Ingredientes (uno por línea)</label>
                                <textarea class="form-control" name="ingredientes" id="rec_ing" rows="4" required></textarea>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Preparación paso a paso</label>
                                <textarea class="form-control" name="preparacion" id="rec_prep" rows="4" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label>Alérgenos (ej: lactosa, gluten, mariscos, huevo)</label>
                                <input type="text" class="form-control" name="alergenos" id="rec_alerg">
                            </div>
                            <div class="col-md-6 form-group">
                                <label>Foto opcional (máx. 3 MB)</label>
                                <input type="file" class="form-control-file" name="imagen" accept="image/*">
                            </div>
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success font-weight-bold">Guardar Receta</button>
                        </div>
                    </form>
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
function nuevaReceta() {
    document.getElementById('frmReceta').reset();
    document.getElementById('rec_id').value = '0';
    document.getElementById('rec_modal_title').textContent = 'Nueva Receta Saludable';
    $('#modalReceta').modal('show');
}
function editarReceta(r) {
    document.getElementById('rec_id').value = r.id;
    document.getElementById('rec_modal_title').textContent = 'Editar Receta #' + r.id;
    document.getElementById('rec_titulo').value = r.titulo || '';
    document.getElementById('rec_categoria').value = r.categoria || 'Almuerzo';
    document.getElementById('rec_dieta').value = r.tipo_dieta || 'omnívora';
    document.getElementById('rec_objetivo').value = r.objetivo || 'mantener salud';
    document.getElementById('rec_tiempo').value = r.tiempo_min || 20;
    document.getElementById('rec_cal').value = r.calorias || 0;
    document.getElementById('rec_prot').value = r.proteinas || 0;
    document.getElementById('rec_carb').value = r.carbohidratos || 0;
    document.getElementById('rec_gras').value = r.grasas || 0;
    document.getElementById('rec_ing').value = r.ingredientes || '';
    document.getElementById('rec_prep').value = r.preparacion || '';
    document.getElementById('rec_alerg').value = r.alergenos || '';
    $('#modalReceta').modal('show');
}
function eliminarReceta(id) {
    Swal.fire({ title: '¿Eliminar receta?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí, eliminar' })
        .then(res => {
            if (!res.isConfirmed) return;
            fetch('<?= base_url('admin/recetas/eliminar/'); ?>' + id, { method: 'POST' })
                .then(r => r.json()).then(() => location.reload());
        });
}
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('frmReceta').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('<?= base_url('admin/recetas/guardar'); ?>', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => Swal.fire(res.ok ? '¡Guardado!' : 'Error', res.message, res.ok ? 'success' : 'error').then(() => { if (res.ok) location.reload(); }));
    });
});
</script>
