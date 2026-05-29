<?php

class ClienteController {

    private $modelo;

    public function __construct() {
        $this->modelo = new ClienteModel();
    }

    public function index() {
        global $BASE_URL;

        $guardado = false;

        // si llego un formulario lo guardamos
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!empty($_POST['nombre']) && !empty($_POST['ap_paterno']) && !empty($_POST['telefono'])
                && !empty($_POST['contrasena']) && !empty($_POST['direccion']) && !empty($_POST['cp'])) {

                $this->modelo->guardarCliente(
                    $_POST['nombre'],
                    $_POST['ap_paterno'],
                    $_POST['telefono'],
                    $_POST['contrasena'],
                    $_POST['direccion'],
                    $_POST['cp']
                );
                $guardado = true;
            }
        }

        $clientes = $this->modelo->getClientes();
        require 'views/Cliente/index.php';
    }

    public function editar() {
        global $BASE_URL;
        $id = $_GET['id'];
        $cliente = $this->modelo->getClientePorId($id);
        require 'views/Cliente/modificar.php';
    }

    public function actualizar() {
        global $BASE_URL;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->actualizarCliente(
                $_POST['id'],
                $_POST['nombre'],
                $_POST['ap_paterno'],
                $_POST['telefono'],
                $_POST['contrasena'],
                $_POST['direccion'],
                $_POST['cp']
            );
        }
        header('Location: ' . $BASE_URL . '?controller=cliente');
        exit;
    }

    public function eliminar() {
        global $BASE_URL;
        $id = $_GET['id'];
        $this->modelo->eliminarCliente($id);
        header('Location: ' . $BASE_URL . '?controller=cliente');
        exit;
    }

    public function reporte() {
        $clientes = $this->modelo->getClientesReporte();
        require 'views/Cliente/reporte_pdf.php';
    }
}
