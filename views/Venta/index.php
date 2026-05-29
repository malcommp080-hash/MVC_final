<?php
$titulo = 'Ventas';
require 'views/layouts/header.php';
?>

<h2>Ventas</h2>
<hr>

<?php if ($guardado): ?>
<div class="alert alert-success">Venta guardada correctamente.</div>
<?php endif; ?>

<!-- formulario para agregar venta -->
<div class="card mb-4">
    <div class="card-header">Agregar Venta</div>
    <div class="card-body">
        <form method="POST" action="<?php echo $BASE_URL; ?>?controller=venta">
            <div class="row">
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Fecha</label>
                        <input type="date" name="fecha" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Realizacion</label>
                        <input type="text" name="realizacion" class="form-control" placeholder="Descripcion" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Total ($)</label>
                        <input type="number" step="0.01" name="total" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Total Piezas</label>
                        <input type="number" name="total_piezas" class="form-control" placeholder="0" required>
                    </div>
                </div>
            </div>
            <div class="form-group">
                <label>Cliente</label>
                <select name="id_cliente" class="form-control" required>
                    <option value="">-- Selecciona un cliente --</option>
                    <?php foreach ($clientes as $c): ?>
                    <option value="<?php echo $c['Id_cliente']; ?>">
                        <?php echo $c['Nombre'] . ' ' . $c['Ap_paterno']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-success">Guardar Venta</button>
        </form>
    </div>
</div>

<!-- tabla de ventas -->
<div class="card">
    <div class="card-header">Lista de Ventas</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Realizacion</th>
                    <th>Total</th>
                    <th>Cliente</th>
                    <th>Piezas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($ventas as $v): ?>
                <tr>
                    <td>#<?php echo $v['Id_venta']; ?></td>
                    <td><?php echo $v['Fecha']; ?></td>
                    <td><?php echo htmlspecialchars($v['Realizacion']); ?></td>
                    <td>$<?php echo number_format($v['Total'], 2); ?></td>
                    <td><?php echo htmlspecialchars($v['Nombre'] . ' ' . $v['Ap_paterno']); ?></td>
                    <td><?php echo $v['Total_piezas']; ?></td>
                    <td>
                        <a href="<?php echo $BASE_URL; ?>?controller=venta&action=editar&id=<?php echo $v['Id_venta']; ?>"
                           class="btn btn-sm btn-warning">Editar</a>
                        <a href="<?php echo $BASE_URL; ?>?controller=venta&action=eliminar&id=<?php echo $v['Id_venta']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Seguro que quieres eliminar esta venta?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>
