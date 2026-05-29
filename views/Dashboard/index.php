<?php require 'views/layouts/header.php'; ?>

<h2>Dashboard</h2>
<hr>

<!-- tarjetas de resumen -->
<div class="row">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Clientes</h5>
                <h2><?php echo $total_clientes; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Ventas</h5>
                <h2><?php echo $total_ventas; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Prendas</h5>
                <h2><?php echo $total_prendas; ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Ventas</h5>
                <h2>$<?php echo $monto_total; ?></h2>
            </div>
        </div>
    </div>
</div>

<!-- grafica de ventas por mes -->
<div class="card mb-4">
    <div class="card-body">
        <h5>Ventas por Mes</h5>
        <canvas id="graficaVentas" height="100"></canvas>
    </div>
</div>

<!-- ultimos registros -->
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Ultimos Clientes</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Telefono</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ultimos_clientes as $c): ?>
                        <tr>
                            <td><?php echo $c['Id_cliente']; ?></td>
                            <td><?php echo $c['Nombre'] . ' ' . $c['Ap_paterno']; ?></td>
                            <td><?php echo $c['Telefono']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Ultimas Ventas</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Cliente</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ultimas_ventas as $v): ?>
                        <tr>
                            <td>#<?php echo $v['Id_venta']; ?></td>
                            <td><?php echo $v['Nombre'] . ' ' . $v['Ap_paterno']; ?></td>
                            <td>$<?php echo number_format($v['Total'], 2); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
var ctx = document.getElementById('graficaVentas').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Total Ventas ($)',
            data: <?php echo json_encode($totales); ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.5)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    }
});
</script>

<?php require 'views/layouts/footer.php'; ?>
