<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-apple-alt mr-2"></i>Tabla de Información Nutricional</h3>
                <p class="mb-0" style="opacity:0.9;">Consulta calorías, proteínas, carbohidratos, grasas y fibra por cada 100 g de alimentos reales (100% local, sin API)</p>
            </div>
            <a href="<?= base_url('calculadora-nutricional'); ?>" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0">
                <i class="fas fa-calculator mr-1"></i> Ir a la Calculadora
            </a>
        </div>

        <div class="card nutri-card mb-4">
            <div class="card-body">
                <div class="row align-items-end">
                    <div class="col-md-5 form-group mb-md-0">
                        <label class="small font-weight-bold">Buscar alimento</label>
                        <input type="text" id="filtroAlimentoNombre" class="form-control" placeholder="Ej: pollo, huevo, arroz, aguacate, banano..." oninput="filtrarAlimentosTabla()">
                    </div>
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Categoría</label>
                        <select id="filtroAlimentoCat" class="form-control" onchange="filtrarAlimentosTabla()">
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
                    <div class="col-md-3 form-group mb-md-0">
                        <label class="small font-weight-bold">Calorías máx. (por 100g)</label>
                        <input type="number" id="filtroAlimentoCal" class="form-control" placeholder="Ej: 200" oninput="filtrarAlimentosTabla()">
                    </div>
                </div>
            </div>
        </div>

        <div class="card nutri-card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0" id="tablaInfoAlimentos">
                        <thead class="thead-dark">
                            <tr>
                                <th>Alimento</th>
                                <th>Categoría</th>
                                <th class="text-right">Calorías (kcal)</th>
                                <th class="text-right">Proteínas (g)</th>
                                <th class="text-right">Carbs (g)</th>
                                <th class="text-right">Grasas (g)</th>
                                <th class="text-right">Fibra (g)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($alimentos ?? []) as $a): ?>
                                <tr data-nombre="<?= strtolower(esc($a['nombre'])); ?>" data-cat="<?= strtolower(esc($a['categoria'])); ?>" data-cal="<?= (float) $a['calorias']; ?>">
                                    <td class="font-weight-bold">
                                        <div class="d-flex align-items-center" style="gap:10px;">
                                            <?php if (!empty($a['imagen_url'])): ?>
                                                <img src="<?= esc($a['imagen_url']); ?>" alt="<?= esc($a['nombre']); ?>" loading="lazy" style="width:44px;height:36px;object-fit:cover;border-radius:6px;border:1px solid #e2e8f0;flex-shrink:0;">
                                            <?php endif; ?>
                                            <span><?= esc($a['nombre']); ?></span>
                                        </div>
                                    </td>
                                    <td><span class="badge badge-info"><?= esc($a['categoria']); ?></span></td>
                                    <td class="text-right font-weight-bold text-success"><?= $a['calorias']; ?></td>
                                    <td class="text-right"><?= $a['proteinas']; ?></td>
                                    <td class="text-right"><?= $a['carbohidratos']; ?></td>
                                    <td class="text-right"><?= $a['grasas']; ?></td>
                                    <td class="text-right"><?= $a['fibra']; ?></td>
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
function filtrarAlimentosTabla() {
    const q = (document.getElementById('filtroAlimentoNombre').value || '').toLowerCase().trim();
    const cat = (document.getElementById('filtroAlimentoCat').value || '').toLowerCase().trim();
    const maxCal = parseFloat(document.getElementById('filtroAlimentoCal').value) || 0;
    document.querySelectorAll('#tablaInfoAlimentos tbody tr').forEach(tr => {
        const nom = tr.dataset.nombre || '';
        const c = tr.dataset.cat || '';
        const cal = parseFloat(tr.dataset.cal) || 0;
        const ok = (!q || nom.includes(q)) && (!cat || c === cat) && (!maxCal || cal <= maxCal);
        tr.style.display = ok ? '' : 'none';
    });
}
</script>
