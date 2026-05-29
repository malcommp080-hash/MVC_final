<?php

class PrendaController {

    private $modelo;

    public function __construct() {
        $this->modelo = new PrendaModel();
    }

    public function index() {
        global $BASE_URL;

        $guardado = false;

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!empty($_POST['prendas']) && isset($_POST['num_piezas'])) {
                $this->modelo->guardarPrenda($_POST['prendas'], $_POST['num_piezas']);
                $guardado = true;
            }
        }

        $prendas = $this->modelo->getPrendas();
        require 'views/Prenda/index.php';
    }

    public function editar() {
        global $BASE_URL;
        $id     = $_GET['id'];
        $prenda = $this->modelo->getPrendaPorId($id);
        require 'views/Prenda/modificar.php';
    }

    public function actualizar() {
        global $BASE_URL;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->modelo->actualizarPrenda($_POST['id'], $_POST['prendas'], $_POST['num_piezas']);
        }
        header('Location: ' . $BASE_URL . '?controller=prenda');
        exit;
    }

    public function eliminar() {
        global $BASE_URL;
        $id = $_GET['id'];
        $this->modelo->eliminarPrenda($id);
        header('Location: ' . $BASE_URL . '?controller=prenda');
        exit;
    }
}
