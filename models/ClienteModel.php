<?php

class ClienteModel extends Conexion {

    public function __construct() {
        parent::__construct();
    }

    public function getClientes() {
        $resultado = $this->db->query("SELECT * FROM cliente ORDER BY Id_cliente DESC");
        $clientes = array();
        while ($fila = $resultado->fetch_assoc()) {
            $clientes[] = $fila;
        }
        return $clientes;
    }

   
    public function getClientePorId($id) {
        $id = intval($id);
        $resultado = $this->db->query("SELECT * FROM cliente WHERE Id_cliente = $id");
        return $resultado->fetch_assoc();
    }

    public function contarClientes() {
        $resultado = $this->db->query("SELECT COUNT(*) as total FROM cliente");
        $fila = $resultado->fetch_assoc();
        return $fila['total'];
    }


    public function getUltimosClientes() {
        $resultado = $this->db->query("SELECT * FROM cliente ORDER BY Id_cliente DESC LIMIT 5");
        $clientes = array();
        while ($fila = $resultado->fetch_assoc()) {
            $clientes[] = $fila;
        }
        return $clientes;
    }


    public function guardarCliente($nombre, $apellido, $telefono, $contrasena, $direccion, $cp) {
        $nombre    = $this->db->real_escape_string($nombre);
        $apellido  = $this->db->real_escape_string($apellido);
        $telefono  = $this->db->real_escape_string($telefono);
        $direccion = $this->db->real_escape_string($direccion);
        $cp        = $this->db->real_escape_string($cp);
        $pass      = password_hash($contrasena, PASSWORD_DEFAULT);

        $sql = "INSERT INTO cliente (Nombre, Ap_paterno, Telefono, Contrasena, Direccion, CP)
                VALUES ('$nombre', '$apellido', '$telefono', '$pass', '$direccion', '$cp')";

        return $this->db->query($sql);
    }


    public function actualizarCliente($id, $nombre, $apellido, $telefono, $contrasena, $direccion, $cp) {
        $id        = intval($id);
        $nombre    = $this->db->real_escape_string($nombre);
        $apellido  = $this->db->real_escape_string($apellido);
        $telefono  = $this->db->real_escape_string($telefono);
        $direccion = $this->db->real_escape_string($direccion);
        $cp        = $this->db->real_escape_string($cp);

        if (!empty($contrasena)) {
            $pass = password_hash($contrasena, PASSWORD_DEFAULT);
            $sql = "UPDATE cliente SET Nombre='$nombre', Ap_paterno='$apellido', Telefono='$telefono',
                    Contrasena='$pass', Direccion='$direccion', CP='$cp' WHERE Id_cliente=$id";
        } else {
            $sql = "UPDATE cliente SET Nombre='$nombre', Ap_paterno='$apellido', Telefono='$telefono',
                    Direccion='$direccion', CP='$cp' WHERE Id_cliente=$id";
        }

        return $this->db->query($sql);
    }


    public function eliminarCliente($id) {
        $id = intval($id);
        return $this->db->query("DELETE FROM cliente WHERE Id_cliente = $id");
    }


    public function getClientesReporte() {
        $resultado = $this->db->query("SELECT * FROM cliente");
        $clientes = array();
        while ($fila = $resultado->fetch_assoc()) {
            $clientes[] = $fila;
        }
        return $clientes;
    }
}
