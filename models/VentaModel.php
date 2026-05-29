<?php

class VentaModel extends Conexion {

    public function __construct() {
        parent::__construct();
    }

    
    public function getVentas() {
        $resultado = $this->db->query(
            "SELECT v.*, c.Nombre, c.Ap_paterno
             FROM venta v
             INNER JOIN cliente c ON v.Id_cliente = c.Id_cliente
             ORDER BY v.Id_venta DESC"
        );
        $ventas = array();
        while ($fila = $resultado->fetch_assoc()) {
            $ventas[] = $fila;
        }
        return $ventas;
    }

   
    public function getVentaPorId($id) {
        $id = intval($id);
        $resultado = $this->db->query("SELECT * FROM venta WHERE Id_venta = $id");
        return $resultado->fetch_assoc();
    }

  
    public function contarVentas() {
        $resultado = $this->db->query("SELECT COUNT(*) as total FROM venta");
        $fila = $resultado->fetch_assoc();
        return $fila['total'];
    }

    public function sumarVentas() {
        $resultado = $this->db->query("SELECT SUM(Total) as suma FROM venta");
        $fila = $resultado->fetch_assoc();
        if ($fila['suma'] == null) return '0.00';
        return number_format($fila['suma'], 2);
    }

    
    public function getUltimasVentas() {
        $resultado = $this->db->query(
            "SELECT v.*, c.Nombre, c.Ap_paterno FROM venta v
             INNER JOIN cliente c ON v.Id_cliente = c.Id_cliente
             ORDER BY v.Id_venta DESC LIMIT 5"
        );
        $ventas = array();
        while ($fila = $resultado->fetch_assoc()) {
            $ventas[] = $fila;
        }
        return $ventas;
    }

    
    public function getVentasPorMes() {
        $resultado = $this->db->query(
            "SELECT DATE_FORMAT(Fecha,'%b %Y') AS mes, COUNT(*) AS cantidad, SUM(Total) AS total
             FROM venta
             GROUP BY DATE_FORMAT(Fecha,'%Y-%m'), DATE_FORMAT(Fecha,'%b %Y')
             ORDER BY MIN(Fecha) ASC
             LIMIT 6"
        );
        $datos = array();
        while ($fila = $resultado->fetch_assoc()) {
            $datos[] = $fila;
        }
        return $datos;
    }

 
    public function guardarVenta($fecha, $realizacion, $total, $id_cliente, $total_piezas) {
        $fecha        = $this->db->real_escape_string($fecha);
        $realizacion  = $this->db->real_escape_string($realizacion);
        $total        = floatval($total);
        $id_cliente   = intval($id_cliente);
        $total_piezas = intval($total_piezas);

        $sql = "INSERT INTO venta (Fecha, Realizacion, Total, Id_cliente, Total_piezas)
                VALUES ('$fecha', '$realizacion', $total, $id_cliente, $total_piezas)";

        return $this->db->query($sql);
    }


    public function actualizarVenta($id, $fecha, $realizacion, $total, $id_cliente, $total_piezas) {
        $id           = intval($id);
        $fecha        = $this->db->real_escape_string($fecha);
        $realizacion  = $this->db->real_escape_string($realizacion);
        $total        = floatval($total);
        $id_cliente   = intval($id_cliente);
        $total_piezas = intval($total_piezas);

        $sql = "UPDATE venta SET Fecha='$fecha', Realizacion='$realizacion', Total=$total,
                Id_cliente=$id_cliente, Total_piezas=$total_piezas WHERE Id_venta=$id";

        return $this->db->query($sql);
    }

   
    public function eliminarVenta($id) {
        $id = intval($id);
        return $this->db->query("DELETE FROM venta WHERE Id_venta = $id");
    }
}
