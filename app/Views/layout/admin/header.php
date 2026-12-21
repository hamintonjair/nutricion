<?php $marcaApp = \App\Models\AppConfigModel::obtenerMarca(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($marcaApp['nombre']); ?> | Planificación Nutricional</title>
    <!-- GLOBAL MAINLY STYLES-->
    <link href="<?= base_url('assets/vendors/bootstrap/dist/css/bootstrap.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/vendors/font-awesome/css/font-awesome.min.css'); ?>" rel="stylesheet" />
    <link href="<?= base_url('assets/vendors/themify-icons/css/themify-icons.css'); ?>" rel="stylesheet" />
    <!-- PLUGINS STYLES-->
    <link href="<?= base_url('assets/vendors/jvectormap/jquery-jvectormap-2.0.3.css'); ?>" rel="stylesheet" />
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- THEME STYLES-->
    <link href="<?= base_url('assets/css/main.min.css'); ?>" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .header .page-brand {
            background-color: #0f766e !important;
        }
        .page-sidebar {
            background-color: #134e4a !important;
        }
        .side-menu > li.active > a,
        .side-menu > li > a:hover,
        .side-menu > li > a:focus {
            background-color: #0f766e !important;
            color: #ffffff !important;
        }
        .side-menu .heading {
            color: #99f6e4 !important;
            font-weight: 700;
            letter-spacing: 0.06em;
        }
        .nutri-banner {
            background: linear-gradient(135deg, #0f766e 0%, #10b981 100%);
            color: #ffffff;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 22px;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.16);
        }
        .nutri-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 4px 16px rgba(15, 23, 42, 0.06);
        }
        .content-wrapper {
            min-height: calc(100vh - 56px);
            display: flex;
            flex-direction: column;
        }
        .page-content {
            flex: 1 0 auto;
        }
        .nutri-footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 14px 24px;
            font-size: 13px;
            color: #64748b;
            margin-top: auto;
        }
    </style>
</head>
