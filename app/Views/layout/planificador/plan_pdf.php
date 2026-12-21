<?php
$p = $perfil ?? [];
$peso = (float) ($p['peso'] ?? 0);
$altM = ((float) ($p['altura'] ?? 0)) / 100;
$imc = ($peso > 0 && $altM > 0) ? round($peso / ($altM * $altM), 1) : '—';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Plan Nutricional Semanal — <?= esc($marca['nombre'] ?? 'NutriPlan Pro'); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= !empty($marca['logo']) ? esc($marca['logo']) : base_url('assets/img/favicon.svg?v=2'); ?>">
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #1e293b; margin: 24px; }
        .top-bar { background: #0f766e; color: #fff; padding: 18px 24px; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; }
        .top-bar img { max-height: 46px; background: #fff; padding: 4px 10px; border-radius: 8px; }
        .meta-box { display: flex; gap: 14px; flex-wrap: wrap; background: #f0fdf4; border: 1px solid #bbf7d0; padding: 12px 16px; border-radius: 10px; margin-bottom: 18px; font-size: 13px; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th { background: #0f766e; color: #fff; padding: 10px; text-align: left; }
        td { border: 1px solid #cbd5e1; padding: 10px; vertical-align: top; }
        tr:nth-child(even) td { background: #f8fafc; }
        .actions { margin-bottom: 16px; text-align: right; }
        .btn { background: #0f766e; color: #fff; border: 0; padding: 10px 18px; border-radius: 8px; cursor: pointer; font-weight: bold; }
        @media print { .actions { display: none; } body { margin: 8px; } }
    </style>
</head>
<body>
    <div class="actions">
        <button class="btn" onclick="window.print()">Imprimir / Guardar como PDF</button>
    </div>
    <div class="top-bar">
        <div>
            <h2 style="margin:0 0 4px 0;"><?= esc($marca['nombre'] ?? 'NutriPlan Pro'); ?></h2>
            <div style="font-size:12px;opacity:0.9;">Plan de Alimentación Semanal Personalizado &bull; Emitido: <?= date('Y-m-d'); ?></div>
        </div>
        <?php if (!empty($marca['logo'])): ?>
            <img src="<?= esc($marca['logo']); ?>" alt="Logo">
        <?php endif; ?>
    </div>

    <div class="meta-box">
        <div><strong>Paciente / Usuario:</strong> <?= esc(trim(($p['nombre'] ?? '') . ' ' . ($p['apellidos'] ?? ''))); ?></div>
        <div><strong>Objetivo:</strong> <?= esc($p['objetivo_salud'] ?? '—'); ?></div>
        <div><strong>Dieta:</strong> <?= esc($p['tipo_dieta'] ?? '—'); ?></div>
        <div><strong>IMC:</strong> <?= $imc; ?></div>
        <div><strong>Meta diaria:</strong> <?= (int) ($p['calorias_diarias'] ?? 0); ?> kcal (P: <?= (int) ($p['proteinas_diarias'] ?? 0); ?>g | C: <?= (int) ($p['carbohidratos_diarios'] ?? 0); ?>g | G: <?= (int) ($p['grasas_diarias'] ?? 0); ?>g)</div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:13%;">Día</th>
                <th style="width:29%;">Desayuno</th>
                <th style="width:29%;">Almuerzo</th>
                <th style="width:29%;">Cena</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($planificacion)): ?>
                <?php foreach ($planificacion as $row): ?>
                    <tr>
                        <td><strong><?= esc($row['dia']); ?></strong></td>
                        <td><?= esc($row['desayuno'] ?: '—'); ?></td>
                        <td><?= esc($row['almuerzo'] ?: '—'); ?></td>
                        <td><?= esc($row['cena'] ?: '—'); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" style="text-align:center;color:#64748b;">Aún no tienes comidas registradas en tu planificador semanal.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <p style="margin-top:24px;font-size:11px;color:#64748b;text-align:center;">
        Generado por <?= esc($marca['nombre'] ?? 'NutriPlan Pro'); ?> &mdash; Desarrollado por Developer Jojama (https://dev-jojama.onrender.com/)
    </p>
</body>
</html>
