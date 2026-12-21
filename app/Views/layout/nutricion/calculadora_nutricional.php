<div class="content-wrapper">
    <div class="page-content fade-in-up">
        <div class="nutri-banner d-flex flex-wrap justify-content-between align-items-center">
            <div>
                <h3 class="mb-1 font-weight-bold text-white"><i class="fas fa-calculator mr-2"></i>Calculadora Nutricional de Platos</h3>
                <p class="mb-0" style="opacity:0.9;">Combina alimentos y gramos para calcular el aporte exacto de calorías, proteínas, carbohidratos, grasas y fibra</p>
            </div>
            <button type="button" class="btn btn-light btn-sm font-weight-bold mt-2 mt-md-0" onclick="limpiarCalculadora()">
                <i class="fas fa-eraser mr-1"></i> Limpiar Plato
            </button>
        </div>

        <div class="row">
            <div class="col-lg-5 mb-4">
                <div class="card nutri-card">
                    <div class="card-header bg-white font-weight-bold"><i class="fas fa-plus-circle mr-2 text-success"></i>Agregar Alimento al Plato</div>
                    <div class="card-body">
                        <div class="form-group">
                            <label class="font-weight-bold small">Selecciona un alimento</label>
                            <select id="calc_alimento" class="form-control">
                                <?php foreach (($alimentos ?? []) as $a): ?>
                                    <option value="<?= (int) $a['id']; ?>"
                                        data-nombre="<?= esc($a['nombre']); ?>"
                                        data-cal="<?= (float) $a['calorias']; ?>"
                                        data-prot="<?= (float) $a['proteinas']; ?>"
                                        data-carb="<?= (float) $a['carbohidratos']; ?>"
                                        data-gras="<?= (float) $a['grasas']; ?>"
                                        data-fib="<?= (float) $a['fibra']; ?>">
                                        <?= esc($a['nombre']); ?> (<?= $a['calorias']; ?> kcal / 100g)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold small">Cantidad en gramos (g)</label>
                            <input type="number" id="calc_gramos" class="form-control" value="150" min="5" step="5">
                        </div>
                        <button type="button" class="btn btn-success btn-block font-weight-bold" onclick="agregarAlimentoCalc()">
                            <i class="fas fa-plus mr-1"></i> Añadir al Cálculo
                        </button>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 mb-4">
                <div class="card nutri-card">
                    <div class="card-header bg-white font-weight-bold"><i class="fas fa-chart-pie mr-2 text-primary"></i>Resumen Nutricional del Plato</div>
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-6 col-md mb-2"><div class="p-2 rounded bg-light"><small class="text-muted d-block">Calorías</small><strong class="text-success" id="tot_cal" style="font-size:1.25rem;">0</strong> <small>kcal</small></div></div>
                            <div class="col-6 col-md mb-2"><div class="p-2 rounded bg-light"><small class="text-muted d-block">Proteínas</small><strong id="tot_prot" style="font-size:1.25rem;">0</strong> <small>g</small></div></div>
                            <div class="col-6 col-md mb-2"><div class="p-2 rounded bg-light"><small class="text-muted d-block">Carbs</small><strong id="tot_carb" style="font-size:1.25rem;">0</strong> <small>g</small></div></div>
                            <div class="col-6 col-md mb-2"><div class="p-2 rounded bg-light"><small class="text-muted d-block">Grasas</small><strong id="tot_gras" style="font-size:1.25rem;">0</strong> <small>g</small></div></div>
                            <div class="col-12 col-md mb-2"><div class="p-2 rounded bg-light"><small class="text-muted d-block">Fibra</small><strong id="tot_fib" style="font-size:1.25rem;">0</strong> <small>g</small></div></div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0" id="tblPlatoCalc">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Alimento</th>
                                        <th class="text-right">Gramos</th>
                                        <th class="text-right">Kcal</th>
                                        <th class="text-right">P / C / G</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr id="filaVaciaCalc"><td colspan="5" class="text-center text-muted py-3">Agrega alimentos a la izquierda para calcular tu plato.</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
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
let itemsPlato = [];

function agregarAlimentoCalc() {
    const sel = document.getElementById('calc_alimento');
    const opt = sel.options[sel.selectedIndex];
    const g = parseFloat(document.getElementById('calc_gramos').value) || 0;
    if (!opt || g <= 0) return;
    const f = g / 100;
    itemsPlato.push({
        nombre: opt.dataset.nombre,
        gramos: g,
        cal: +(parseFloat(opt.dataset.cal) * f).toFixed(1),
        prot: +(parseFloat(opt.dataset.prot) * f).toFixed(1),
        carb: +(parseFloat(opt.dataset.carb) * f).toFixed(1),
        gras: +(parseFloat(opt.dataset.gras) * f).toFixed(1),
        fib: +(parseFloat(opt.dataset.fib) * f).toFixed(1),
    });
    renderPlatoCalc();
}

function quitarItemCalc(idx) {
    itemsPlato.splice(idx, 1);
    renderPlatoCalc();
}

function limpiarCalculadora() {
    itemsPlato = [];
    renderPlatoCalc();
}

function renderPlatoCalc() {
    const tbody = document.querySelector('#tblPlatoCalc tbody');
    if (itemsPlato.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-3">Agrega alimentos a la izquierda para calcular tu plato.</td></tr>';
    } else {
        tbody.innerHTML = itemsPlato.map((it, i) => `<tr>
            <td class="font-weight-bold">${it.nombre}</td>
            <td class="text-right">${it.gramos} g</td>
            <td class="text-right text-success font-weight-bold">${it.cal}</td>
            <td class="text-right small">${it.prot}g / ${it.carb}g / ${it.gras}g</td>
            <td class="text-center"><button type="button" class="btn btn-xs btn-outline-danger" onclick="quitarItemCalc(${i})">&times;</button></td>
        </tr>`).join('');
    }
    const sum = (k) => itemsPlato.reduce((a, b) => a + b[k], 0).toFixed(1);
    document.getElementById('tot_cal').textContent = Math.round(parseFloat(sum('cal')));
    document.getElementById('tot_prot').textContent = sum('prot');
    document.getElementById('tot_carb').textContent = sum('carb');
    document.getElementById('tot_gras').textContent = sum('gras');
    document.getElementById('tot_fib').textContent = sum('fib');
}
</script>
