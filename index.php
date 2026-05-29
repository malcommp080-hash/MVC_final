<?php


require 'config/database.php';
require 'models/Conexion.php';
require 'models/ClienteModel.php';
require 'models/VentaModel.php';
require 'models/PrendaModel.php';


require 'controllers/ClienteController.php';
require 'controllers/VentaController.php';
require 'controllers/PrendaController.php';
require 'controllers/DashboardController.php';
require 'controllers/RespaldoController.php';


$controller = isset($_GET['controller']) ? $_GET['controller'] : 'dashboard';
$action     = isset($_GET['action'])     ? $_GET['action']     : 'index';


if ($controller == 'cliente') {
    $ctrl = new ClienteController();

    if ($action == 'index') {
        $ctrl->index();
    } elseif ($action == 'editar') {
        $ctrl->editar();
    } elseif ($action == 'actualizar') {
        $ctrl->actualizar();
    } elseif ($action == 'eliminar') {
        $ctrl->eliminar();
    } elseif ($action == 'reporte') {
        $ctrl->reporte();
    } else {
        $ctrl->index();
    }

} elseif ($controller == 'venta') {
    $ctrl = new VentaController();

    if ($action == 'index') {
        $ctrl->index();
    } elseif ($action == 'editar') {
        $ctrl->editar();
    } elseif ($action == 'actualizar') {
        $ctrl->actualizar();
    } elseif ($action == 'eliminar') {
        $ctrl->eliminar();
    } else {
        $ctrl->index();
    }

} elseif ($controller == 'prenda') {
    $ctrl = new PrendaController();

    if ($action == 'index') {
        $ctrl->index();
    } elseif ($action == 'editar') {
        $ctrl->editar();
    } elseif ($action == 'actualizar') {
        $ctrl->actualizar();
    } elseif ($action == 'eliminar') {
        $ctrl->eliminar();
    } else {
        $ctrl->index();
    }

} elseif ($controller == 'respaldo') {
    $ctrl = new RespaldoController();

    if ($action == 'index') {
        $ctrl->index();
    } elseif ($action == 'descargar') {
        $ctrl->descargar();
    } elseif ($action == 'restaurar') {
        $ctrl->restaurar();
    } else {
        $ctrl->index();
    }

} else {
    
    $ctrl = new DashboardController();
    $ctrl->index();
}
