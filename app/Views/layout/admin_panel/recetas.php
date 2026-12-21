<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-book-open mr-2"></i>Catálogo Propio de Recetas Saludables</h3>
                <p class="mb-0" style="opacity:0.9;">Recetario colombiano e internacional 100% administrable (<?= count($recetas); ?> recetas registradas)</p>
            </div>
            <button type="button" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0" onclick="nuevaReceta()">
                <i class="fas fa-plus mr-1"></i> Nueva Receta
            </button>
        </div>

        <div class="card nutri-card mb-3">
            <div class="card-body py-3">
                <div class="row align-items-end">
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Filtrar por Categoría</label>
                        <select id="filRecCat" class="form-control form-control-sm">
                            <option value="">Todas las categorías</option>
                            <option value="Desayuno">Desayuno</option>
                            <option value="Almuerzo">Almuerzo</option>
                            <option value="Cena">Cena</option>
                            <option value="Snack">Snack</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Filtrar por Tipo de Dieta</label>
                        <select id="filRecDieta" class="form-control form-control-sm">
                            <option value="">Todas las dietas</option>
                            <option value="omnívora">Omnívora</option>
                            <option value="vegetariana">Vegetariana</option>
                            <option value="vegana">Vegana</option>
                            <option value="cetogenica">Cetogénica</option>
                        </select>
                    </div>
                    <div class="col-md-4 text-md-right">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="limpiarFiltrosRecetas()">
                            <i class="fas fa-times mr-1"></i> Quitar filtros
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card nutri-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle" id="tblAdminRecetas" style="width:100%;">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width:128px;">Imágenes</th>
                                <th>Receta</th>
                                <th>Categoría / Dieta</th>
                                <th>Objetivo</th>
                                <th>Macros (porción)</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recetas as $r):
                                $tieneImg = !empty($r['imagen_url']);
                                $tieneCrudo = !empty($r['imagen_crudo_url']);
                            ?>
                                <tr>
                                    <td class="text-center text-nowrap">
                                        <?php if ($tieneImg): ?>
                                            <img src="<?= esc($r['imagen_url']); ?>" alt="Preparado" title="Plato preparado" loading="lazy" style="width:54px;height:42px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;">
                                        <?php endif; ?>
                                        <?php if ($tieneCrudo): ?>
                                            <img src="<?= esc($r['imagen_crudo_url']); ?>" alt="Crudo" title="Ingredientes / Crudo" loading="lazy" style="width:54px;height:42px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;margin-left:4px;">
                                        <?php endif; ?>
                                        <?php if (!$tieneImg && !$tieneCrudo): ?>
                                            <div class="d-inline-flex align-items-center justify-content-center rounded" style="width:62px;height:42px;background:#ecfdf5;color:#0f766e;border:1px dashed #a7f3d0;">
                                                <i class="fas fa-utensils"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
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
                                        <strong><?= (int) $r['calorias']; ?> kcal</strong><br>
                                        P: <?= $r['proteinas']; ?>g &bull; C: <?= $r['carbohidratos']; ?>g &bull; G: <?= $r['grasas']; ?>g
                                    </td>
                                    <td class="text-nowrap">
                                        <button type="button" class="btn btn-sm btn-primary" onclick='editarReceta(<?= json_encode($r, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)' title="Editar receta"><i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="eliminarReceta(<?= (int) $r['id']; ?>)" title="Eliminar receta"><i class="fas fa-trash"></i></button>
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
                        <input type="hidden" name="eliminar_imagen" id="rec_eliminar_img" value="0">
                        <input type="hidden" name="eliminar_imagen_crudo" id="rec_eliminar_img_crudo" value="0">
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
                            <div class="col-md-3 form-group"><label>Calorías (kcal)</label><input type="number" class="form-control" name="calorias" id="rec_cal" required></div>
                            <div class="col-md-3 form-group"><label>Proteínas (g)</label><input type="number" step="0.1" class="form-control" name="proteinas" id="rec_prot" required></div>
                            <div class="col-md-3 form-group"><label>Carbohidratos (g)</label><input type="number" step="0.1" class="form-control" name="carbohidratos" id="rec_carb" required></div>
                            <div class="col-md-3 form-group"><label>Grasas (g)</label><input type="number" step="0.1" class="form-control" name="grasas" id="rec_gras" required></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Ingredientes (uno por línea)</label>
                                <textarea class="form-control" name="ingredientes" id="rec_ing" rows="5" required></textarea>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold">Preparación completa paso a paso</label>
                                <textarea class="form-control" name="preparacion" id="rec_prep" rows="5" required></textarea>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12 form-group">
                                <label class="font-weight-bold">Alérgenos</label>
                                <input type="text" class="form-control" name="alergenos" id="rec_alerg" placeholder="Ej: lactosa, gluten, huevo">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold small">Foto 1: Plato Preparado (máx. 3 MB)</label>
                                <input type="file" class="form-control-file" name="imagen" id="rec_imagen_input" accept="image/jpeg,image/png,image/webp">
                                <div id="rec_preview_box" class="mt-2 p-2 border rounded bg-light d-none align-items-center justify-content-between" style="gap:8px;">
                                    <img id="rec_preview_img" src="" alt="Preparado" style="max-height:64px;max-width:110px;object-fit:cover;border-radius:6px;">
                                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="quitarImagenReceta()">
                                        <i class="fas fa-trash mr-1"></i> Quitar
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold small">Foto 2: Alimento Crudo / Ingredientes (máx. 3 MB)</label>
                                <input type="file" class="form-control-file" name="imagen_crudo" id="rec_imagen_crudo_input" accept="image/jpeg,image/png,image/webp">
                                <div id="rec_preview_crudo_box" class="mt-2 p-2 border rounded bg-light d-none align-items-center justify-content-between" style="gap:8px;">
                                    <img id="rec_preview_crudo_img" src="" alt="Crudo" style="max-height:64px;max-width:110px;object-fit:cover;border-radius:6px;">
                                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="quitarImagenCrudoReceta()">
                                        <i class="fas fa-trash mr-1"></i> Quitar
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="text-right mt-2">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success font-weight-bold px-4">Guardar Receta</button>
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
let dtRecetas = null;

function mostrarPreviewReceta(src) {
    const box = document.getElementById('rec_preview_box');
    const img = document.getElementById('rec_preview_img');
    if (src) {
        img.src = src;
        box.classList.remove('d-none');
        box.classList.add('d-flex');
    } else {
        img.src = '';
        box.classList.add('d-none');
        box.classList.remove('d-flex');
    }
}

function quitarImagenReceta() {
    document.getElementById('rec_imagen_input').value = '';
    document.getElementById('rec_eliminar_img').value = '1';
    mostrarPreviewReceta('');
}

function mostrarPreviewCrudo(src) {
    const box = document.getElementById('rec_preview_crudo_box');
    const img = document.getElementById('rec_preview_crudo_img');
    if (src) {
        img.src = src;
        box.classList.remove('d-none');
        box.classList.add('d-flex');
    } else {
        img.src = '';
        box.classList.add('d-none');
        box.classList.remove('d-flex');
    }
}

function quitarImagenCrudoReceta() {
    document.getElementById('rec_imagen_crudo_input').value = '';
    document.getElementById('rec_eliminar_img_crudo').value = '1';
    mostrarPreviewCrudo('');
}

function nuevaReceta() {
    document.getElementById('frmReceta').reset();
    document.getElementById('rec_id').value = '0';
    document.getElementById('rec_eliminar_img').value = '0';
    document.getElementById('rec_eliminar_img_crudo').value = '0';
    document.getElementById('rec_modal_title').textContent = 'Nueva Receta Saludable';
    mostrarPreviewReceta('');
    mostrarPreviewCrudo('');
    $('#modalReceta').modal('show');
}

function editarReceta(r) {
    document.getElementById('rec_id').value = r.id;
    document.getElementById('rec_eliminar_img').value = '0';
    document.getElementById('rec_eliminar_img_crudo').value = '0';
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
    document.getElementById('rec_imagen_input').value = '';
    document.getElementById('rec_imagen_crudo_input').value = '';
    mostrarPreviewReceta(r.imagen_url || '');
    mostrarPreviewCrudo(r.imagen_crudo_url || '');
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

function limpiarFiltrosRecetas() {
    document.getElementById('filRecCat').value = '';
    document.getElementById('filRecDieta').value = '';
    if (dtRecetas) {
        dtRecetas.search('').columns().search('').draw();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    dtRecetas = $('#tblAdminRecetas').DataTable({
        pageLength: 10,
        order: [],
        language: { url: 'https://cdn.datatables.net/plug-ins/1.12.1/i18n/es-ES.json' }
    });

    function aplicarFiltrosRecetas() {
        const cat = document.getElementById('filRecCat').value;
        const dieta = document.getElementById('filRecDieta').value;
        const term = [cat, dieta].filter(Boolean).join(' ');
        dtRecetas.column(2).search(term).draw();
    }
    document.getElementById('filRecCat').addEventListener('change', aplicarFiltrosRecetas);
    document.getElementById('filRecDieta').addEventListener('change', aplicarFiltrosRecetas);

    document.getElementById('rec_imagen_input').addEventListener('change', function() {
        const file = this.files && this.files[0];
        if (file) {
            document.getElementById('rec_eliminar_img').value = '0';
            const reader = new FileReader();
            reader.onload = ev => mostrarPreviewReceta(ev.target.result);
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('rec_imagen_crudo_input').addEventListener('change', function() {
        const file = this.files && this.files[0];
        if (file) {
            document.getElementById('rec_eliminar_img_crudo').value = '0';
            const reader = new FileReader();
            reader.onload = ev => mostrarPreviewCrudo(ev.target.result);
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('frmReceta').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('<?= base_url('admin/recetas/guardar'); ?>', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => Swal.fire(res.ok ? '¡Guardado!' : 'Error', res.message, res.ok ? 'success' : 'error').then(() => { if (res.ok) location.reload(); }));
    });
});
</script>
