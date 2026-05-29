<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo isset($titulo) ? $titulo : 'Sistema'; ?></title>
    <!-- bootstrap y fontawesome desde internet -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            width: 220px;
            min-height: 100vh;
            background-color: #343a40;
            position: fixed;
            top: 0;
            left: 0;
        }
        .sidebar a {
            color: #adb5bd;
            display: block;
            padding: 10px 20px;
            text-decoration: none;
        }
        .sidebar a:hover {
            background-color: #495057;
            color: white;
        }
        .sidebar .titulo-menu {
            color: white;
            font-weight: bold;
            font-size: 18px;
            padding: 15px 20px;
            border-bottom: 1px solid #495057;
        }
        .contenido {
            margin-left: 220px;
            padding: 20px;
        }
    </style>
</head>
<body>

<!-- menu lateral -->
<div class="sidebar">
    <div class="titulo-menu">Sistema</div>
    <a href="<?php echo $BASE_URL; ?>?controller=dashboard"><i class="fas fa-home"></i> Dashboard</a>
    <a href="<?php echo $BASE_URL; ?>?controller=cliente"><i class="fas fa-users"></i> Clientes</a>
    <a href="<?php echo $BASE_URL; ?>?controller=venta"><i class="fas fa-dollar-sign"></i> Ventas</a>
    <a href="<?php echo $BASE_URL; ?>?controller=prenda"><i class="fas fa-tshirt"></i> Prendas</a>
    <hr style="border-color:#495057;">
    <a href="<?php echo $BASE_URL; ?>?controller=respaldo"><i class="fas fa-database"></i> Respaldo BD</a>
    <a href="<?php echo $BASE_URL; ?>?controller=cliente&action=reporte"><i class="fas fa-file-pdf"></i> Reporte PDF</a>
</div>

<div class="contenido">
