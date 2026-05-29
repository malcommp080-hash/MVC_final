<?php

class PrendaModel extends Conexion {

    public function __construct() {
        parent::__construct();
    }


    public function getPrendas() {
        $resultado = $this->db->query("SELECT * FROM prendas ORDER BY Id_prendas DESC");
        $prendas = array();
        while ($fila = $resultado->fetch_assoc()) {
            $prendas[] = $fila;
        }
        return $prendas;
    }


    public function getPrendaPorId($id) {
        $id = intval($id);
        $resultado = $this->db->query("SELECT * FROM prendas WHERE Id_prendas = $id");
        return $resultado->fetch_assoc();
    }

  
    public function contarPrendas() {
        $resultado = $this->db->query("SELECT COUNT(*) as total FROM prendas");
        $fila = $resultado->fetch_assoc();
        return $fila['total'];
    }

  
    public function guardarPrenda($nombre, $num_piezas) {
        $nombre     = $this->db->real_escape_string($nombre);
        $num_piezas = intval($num_piezas);
        return $this->db->query("INSERT INTO prendas (Prendas, Num_piezas) VALUES ('$nombre', $num_piezas)");
    }

    public function actualizarPrenda($id, $nombre, $num_piezas) {
        $id         = intval($id);
        $nombre     = $this->db->real_escape_string($nombre);
        $num_piezas = intval($num_piezas);
        return $this->db->query("UPDATE prendas SET Prendas='$nombre', Num_piezas=$num_piezas WHERE Id_prendas=$id");
    }

   
    public function eliminarPrenda($id) {
        $id = intval($id);
        return $this->db->query("DELETE FROM prendas WHERE Id_prendas = $id");
    }
}
