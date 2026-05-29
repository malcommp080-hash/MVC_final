<?php

class RespaldoController {

    public function index() {
        global $BASE_URL;
        $mensaje = '';
        $error   = '';
        require 'views/Respaldo/index.php';
    }

    public function descargar() {
        global $host, $usuario, $password, $base_de_datos;

        $db = new mysqli($host, $usuario, $password, $base_de_datos);
        $fecha  = date('Y-m-d_H-i-s');
        $nombre = "respaldo_$fecha.sql";

        header('Content-Type: application/octet-stream');
        header("Content-Disposition: attachment; filename=$nombre");

        echo "-- Respaldo de: $base_de_datos\n";
        echo "-- Fecha: " . date('Y-m-d H:i:s') . "\n\n";
        echo "SET FOREIGN_KEY_CHECKS=0;\n\n";

        $tablas = $db->query('SHOW TABLES');
        while ($tabla = $tablas->fetch_array()) {
            $t = $tabla[0];
            echo "DROP TABLE IF EXISTS `$t`;\n";
            $create = $db->query("SHOW CREATE TABLE `$t`")->fetch_array();
            echo $create[1] . ";\n\n";

            $datos = $db->query("SELECT * FROM `$t`");
            while ($fila = $datos->fetch_row()) {
                $vals = array();
                foreach ($fila as $v) {
                    if ($v === null) {
                        $vals[] = 'NULL';
                    } else {
                        $vals[] = "'" . $db->real_escape_string($v) . "'";
                    }
                }
                echo "INSERT INTO `$t` VALUES (" . implode(', ', $vals) . ");\n";
            }
            echo "\n";
        }

        echo "SET FOREIGN_KEY_CHECKS=1;\n";
        exit;
    }

    public function restaurar() {
        global $BASE_URL;
        $mensaje = '';
        $error   = '';

        if (isset($_FILES['archivo_sql'])) {
            $extension = pathinfo($_FILES['archivo_sql']['name'], PATHINFO_EXTENSION);

            if ($extension != 'sql') {
                $error = 'Solo se permiten archivos .sql';
            } else {
                $conexion = new Conexion();
                $db  = $conexion->db;
                $sql = file_get_contents($_FILES['archivo_sql']['tmp_name']);

                
                $queries = explode(';', $sql);
                $ok   = 0;
                $fail = 0;

                foreach ($queries as $q) {
                    $q = trim($q);
                    if ($q != '') {
                        if ($db->query($q)) {
                            $ok++;
                        } else {
                            $fail++;
                        }
                    }
                }

                $mensaje = "Restauracion completada: $ok correctas, $fail fallidas.";
            }
        }

        require 'views/Respaldo/index.php';
    }
}
