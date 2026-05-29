<?php

class DashboardController {

    public function index() {
        global $BASE_URL;

        $modeloCliente = new ClienteModel();
        $modeloVenta   = new VentaModel();
        $modeloPrenda  = new PrendaModel();

        $total_clientes   = $modeloCliente->contarClientes();
        $total_ventas     = $modeloVenta->contarVentas();
        $total_prendas    = $modeloPrenda->contarPrendas();
        $monto_total      = $modeloVenta->sumarVentas();
        $ultimos_clientes = $modeloCliente->getUltimosClientes();
        $ultimas_ventas   = $modeloVenta->getUltimasVentas();
        $ventasMes        = $modeloVenta->getVentasPorMes();

        $labels  = array();
        $totales = array();
        foreach ($ventasMes as $fila) {
            $labels[]  = $fila['mes'];
            $totales[] = floatval($fila['total']);
        }

        require 'views/Dashboard/index.php';
    }
}
