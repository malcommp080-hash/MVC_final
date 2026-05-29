<?php

class VentaController {

    private $modelo;
    private $modeloCliente;

    public function __construct() {
        $this->modelo        = new VentaModel();
        $this->modeloCliente = new ClienteModel();
    }

    public function index() {
        global $BASE_URL;

        $guardado = false;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!empty($_POST['fecha']) && !empty($_POST['realizacion']) && !empty($_POST['total'])
                && !empty($_POST['id_cliente']) && isset($_POST['total_piezas'])) {

                $this->modelo->guardarVenta(
                    $_POST['fecha'],
                    $_POST['realizacion'],
                    $_POST['total'],
                    $_POST['id_cliente'],
                    $_POST['total_piezas']
                );
                $guardado = true;
            }
        }

        $ventas   = $this->modelo->getVentas();
        $clientes = $this->modeloCliente->getClientes();
        require 'views/Venta/index.php';
    }

    public function editar() {
        global $BASE_URL;
        $id    = $_GET['id'];
        $venta = $this->modelo->getVentaPorId($id);
        $clientes = $this->modeloCliente->getClientes();
        require 'views/Venta/modificar.php';
    }

    public function actualizar() {
        global $BASE_URL;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->actualizarVenta(
                $_POST['id'],
                $_POST['fecha'],
                $_POST['realizacion'],
                $_POST['total'],
                $_POST['id_cliente'],
                $_POST['total_piezas']
            );
        }
        header('Location: ' . $BASE_URL . '?controller=venta');
        exit;
    }

    public function eliminar() {
        global $BASE_URL;
        $id = $_GET['id'];
        $this->modelo->eliminarVenta($id);
        header('Location: ' . $BASE_URL . '?controller=venta');
        exit;
    }
}
