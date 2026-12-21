<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-apple-alt mr-2"></i>Catálogo Propio de Alimentos</h3>
                <p class="mb-0" style="opacity:0.9;">Base nutricional por cada 100 g usada por la Tabla de Alimentos y la Calculadora Nutricional</p>
            </div>
            <button type="button" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0" onclick="nuevoAlimento()">
                <i class="fas fa-plus mr-1"></i> Nuevo Alimento
            </button>
        </div>

        <div class="card nutri-card mb-3">
            <div class="card-body py-3">
                <div class="row align-items-end">
                    <div class="col-md-5 form-group mb-md-0">
                        <label class="small font-weight-bold">Filtrar por Categoría</label>
                        <select id="filAlCat" class="form-control form-control-sm">
                            <option value="">Todas las categorías</option>
                            <option>Proteínas</option>
                            <option>Carbohidratos</option>
                            <option>Grasas Saludables</option>
                            <option>Legumbres</option>
                            <option>Lácteos</option>
                            <option>Frutas</option>
                            <option>Verduras</option>
                        </select>
                    </div>
                    <div class="col-md-7 text-md-right">
                        <span class="badge badge-success px-3 py-2 mr-2"><?= count($alimentos); ?> alimentos registrados</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="limpiarFiltrosAlimentos()">
                            <i class="fas fa-times mr-1"></i> Quitar filtro
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card nutri-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered align-middle" id="tblAdminAlimentos" style="width:100%;">
                        <thead class="thead-dark">
                            <tr>
                                <th style="width:68px;">Foto</th>
                                <th>Alimento</th>
                                <th>Categoría</th>
                                <th>Porción</th>
                                <th>Calorías</th>
                                <th>Prot / Carb / Gras / Fibra</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alimentos as $a): ?>
                                <tr>
                                    <td class="text-center">
                                        <?php if (!empty($a['imagen_url'])): ?>
                                            <img src="<?= esc($a['imagen_url']); ?>" alt="<?= esc($a['nombre']); ?>" loading="lazy"
                                                style="width:52px;height:40px;object-fit:cover;border-radius:6px;border:1px solid #cbd5e1;cursor:zoom-in;"
                                                title="Haz clic para ampliar"
                                                onclick="Swal.fire({title:'<?= esc($a['nombre'], 'js'); ?>', text:'<?= esc($a['categoria'], 'js'); ?> • <?= $a['calorias']; ?> kcal / 100g', imageUrl:'<?= esc($a['imagen_url'], 'js'); ?>', imageAlt:'<?= esc($a['nombre'], 'js'); ?>', confirmButtonText:'Cerrar', confirmButtonColor:'#0f766e'})">
                                        <?php else: ?>
                                            <span class="text-muted"><i class="fas fa-apple-alt"></i></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-weight-bold"><?= esc($a['nombre']); ?></td>
                                    <td><span class="badge badge-info"><?= esc($a['categoria']); ?></span></td>
                                    <td><?= (int) $a['porcion_g']; ?> g</td>
                                    <td class="font-weight-bold"><?= $a['calorias']; ?> kcal</td>
                                    <td class="small text-nowrap">P: <?= $a['proteinas']; ?>g &bull; C: <?= $a['carbohidratos']; ?>g &bull; G: <?= $a['grasas']; ?>g &bull; F: <?= $a['fibra']; ?>g</td>
                                    <td class="text-nowrap">
                                        <button type="button" class="btn btn-sm btn-primary" onclick='editarAlimento(<?= json_encode($a, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'><i class="fas fa-edit"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="eliminarAlimento(<?= (int) $a['id']; ?>)"><i class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalAlimento" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header text-white" style="background:linear-gradient(135deg,#0f766e 0%,#10b981 100%);">
                    <h5 class="modal-title font-weight-bold" id="al_modal_title">Nuevo Alimento</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <form id="frmAlimento" enctype="multipart/form-data">
                        <input type="hidden" name="id" id="al_id" value="0">
                        <div class="form-group">
                            <label class="font-weight-bold">Nombre del alimento *</label>
                            <input type="text" class="form-control" name="nombre" id="al_nombre" required>
                        </div>
                        <div class="row">
                            <div class="col-md-7 form-group">
                                <label>Categoría</label>
                                <select class="form-control" name="categoria" id="al_cat">
                                    <option>Proteínas</option>
                                    <option>Carbohidratos</option>
                                    <option>Grasas Saludables</option>
                                    <option>Verduras</option>
                                    <option>Frutas</option>
                                    <option>Legumbres</option>
                                    <option>Lácteos</option>
                                </select>
                            </div>
                            <div class="col-md-5 form-group">
                                <label>Porción base (g)</label>
                                <input type="number" class="form-control" name="porcion_g" id="al_porc" value="100">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4 form-group"><label>Calorías</label><input type="number" step="0.1" class="form-control" name="calorias" id="al_cal" required></div>
                            <div class="col-md-4 form-group"><label>Proteínas (g)</label><input type="number" step="0.1" class="form-control" name="proteinas" id="al_prot" required></div>
                            <div class="col-md-4 form-group"><label>Carbs (g)</label><input type="number" step="0.1" class="form-control" name="carbohidratos" id="al_carb" required></div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group"><label>Grasas (g)</label><input type="number" step="0.1" class="form-control" name="grasas" id="al_gras" required></div>
                            <div class="col-md-6 form-group"><label>Fibra (g)</label><input type="number" step="0.1" class="form-control" name="fibra" id="al_fib" value="0"></div>
                        </div>
                        <div class="form-group">
                            <label class="small font-weight-bold">Imagen del alimento (opcional, máx. 3 MB)</label>
                            <input type="file" class="form-control-file" name="imagen" accept="image/jpeg,image/png,image/webp">
                        </div>
                        <div class="text-right">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success font-weight-bold">Guardar Alimento</button>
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
function nuevoAlimento() {
    document.getElementById('frmAlimento').reset();
    document.getElementById('al_id').value = '0';
    document.getElementById('al_modal_title').textContent = 'Nuevo Alimento';
    $('#modalAlimento').modal('show');
}
function editarAlimento(a) {
    document.getElementById('al_id').value = a.id;
    document.getElementById('al_modal_title').textContent = 'Editar Alimento';
    document.getElementById('al_nombre').value = a.nombre || '';
    document.getElementById('al_cat').value = a.categoria || 'Proteínas';
    document.getElementById('al_porc').value = a.porcion_g || 100;
    document.getElementById('al_cal').value = a.calorias || 0;
    document.getElementById('al_prot').value = a.proteinas || 0;
    document.getElementById('al_carb').value = a.carbohidratos || 0;
    document.getElementById('al_gras').value = a.grasas || 0;
    document.getElementById('al_fib').value = a.fibra || 0;
    $('#modalAlimento').modal('show');
}
function eliminarAlimento(id) {
    Swal.fire({ title: '¿Eliminar alimento?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Sí, eliminar' })
        .then(res => {
            if (!res.isConfirmed) return;
            fetch('<?= base_url('admin/alimentos/eliminar/'); ?>' + id, { method: 'POST' })
                .then(r => r.json()).then(() => location.reload());
        });
}
let dtAlimentos = null;
function limpiarFiltrosAlimentos() {
    document.getElementById('filAlCat').value = '';
    if (dtAlimentos) dtAlimentos.search('').columns().search('').draw();
}
document.addEventListener('DOMContentLoaded', function() {
    dtAlimentos = $('#tblAdminAlimentos').DataTable({
        pageLength: 15,
        language: { url: 'https://cdn.datatables.net/plug-ins/1.12.1/i18n/es-ES.json' }
    });
    document.getElementById('filAlCat').addEventListener('change', function() {
        dtAlimentos.column(2).search(this.value).draw();
    });
    document.getElementById('frmAlimento').addEventListener('submit', function(e) {
        e.preventDefault();
        fetch('<?= base_url('admin/alimentos/guardar'); ?>', { method: 'POST', body: new FormData(this) })
            .then(r => r.json())
            .then(res => Swal.fire(res.ok ? '¡Guardado!' : 'Error', res.message, res.ok ? 'success' : 'error').then(() => { if (res.ok) location.reload(); }));
    });
});
</script>
