<?php

class Conexion {
    public $db;

    public function __construct() {
        global $host, $usuario, $password, $base_de_datos;

        $this->db = new mysqli($host, $usuario, $password, $base_de_datos);

        if ($this->db->connect_error) {
            die("Error de conexion: " . $this->db->connect_error);
        }

        $this->db->set_charset('utf8mb4');
    }
}
