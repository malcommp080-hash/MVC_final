<?php
$titulo = 'Editar Venta';
require 'views/layouts/header.php';
?>

<h2>Editar Venta #<?php echo $venta['Id_venta']; ?></h2>
<hr>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php echo $BASE_URL; ?>?controller=venta&action=actualizar">
            <input type="hidden" name="id" value="<?php echo $venta['Id_venta']; ?>">

            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="date" name="fecha" class="form-control" value="<?php echo $venta['Fecha']; ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Realizacion</label>
                        <input type="text" name="realizacion" class="form-control" value="<?php echo htmlspecialchars($venta['Realizacion']); ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Total ($)</label>
                        <input type="number" step="0.01" name="total" class="form-control" value="<?php echo $venta['Total']; ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Total Piezas</label>
                        <input type="number" name="total_piezas" class="form-control" value="<?php echo $venta['Total_piezas']; ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Cliente</label>
                <select name="id_cliente" class="form-control">
                    <?php foreach ($clientes as $c): ?>
                    <option value="<?php echo $c['Id_cliente']; ?>"
                        <?php if ($c['Id_cliente'] == $venta['Id_cliente']) echo 'selected'; ?>>
                        <?php echo htmlspecialchars($c['Nombre'] . ' ' . $c['Ap_paterno']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="<?php echo $BASE_URL; ?>?controller=venta" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>
