<?php $marcaApp = \App\Models\AppConfigModel::obtenerMarca(); ?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($marcaApp['nombre']); ?> | Planificación Nutricional</title>
    <link rel="icon" type="image/svg+xml" href="<?= !empty($marcaApp['logo']) ? esc($marcaApp['logo']) : base_url('assets/img/favicon.svg?v=2'); ?>">
    <link rel="shortcut icon" href="<?= !empty($marcaApp['logo']) ? esc($marcaApp['logo']) : base_url('assets/img/favicon.svg?v=2'); ?>">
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
        html, body {
            min-height: 100vh;
            background-color: #f1f5f9 !important;
        }
        .page-wrapper {
            min-height: 100vh;
        }
        .header .page-brand {
            background-color: #0f766e !important;
        }
        .page-sidebar {
            background-color: #134e4a !important;
            position: fixed !important;
            top: 56px;
            bottom: 0;
            left: 0;
            min-height: calc(100vh - 56px) !important;
            overflow-y: auto;
            z-index: 1001;
        }
        .side-menu > li.active > a,
        .side-menu > li > a:hover,
        .side-menu > li > a:focus {
            background-color: #0f766e !important;
            color: #ffffff !important;
        }
        .side-menu .nav-2-level {
            background-color: #0b3b38 !important;
        }
        .side-menu .nav-2-level > li > a {
            color: #ccfbf1 !important;
            background-color: transparent !important;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .side-menu .nav-2-level > li > a:hover,
        .side-menu .nav-2-level > li > a:focus,
        .side-menu .nav-2-level > li > a.active {
            background-color: #10b981 !important;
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
            min-height: 100vh !important;
            display: flex !important;
            flex-direction: column !important;
            padding-top: 72px !important;
            padding-bottom: 0 !important;
            padding-left: 20px !important;
            padding-right: 20px !important;
            background-color: #f1f5f9 !important;
            overflow-x: hidden;
        }
        .page-content {
            flex: 1 0 auto !important;
            padding: 0 0 28px 0 !important;
            width: 100%;
        }
        .nutri-footer {
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            padding: 14px 24px;
            font-size: 13px;
            color: #64748b;
            margin-top: auto !important;
            margin-left: -20px;
            margin-right: -20px;
            flex-shrink: 0;
        }
        @media (max-width: 991.98px) {
            .content-wrapper {
                margin-left: 0 !important;
                padding-left: 14px !important;
                padding-right: 14px !important;
            }
            .nutri-footer {
                margin-left: -14px;
                margin-right: -14px;
            }
        }
    </style>
</head>
