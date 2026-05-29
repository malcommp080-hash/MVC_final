<?php
$titulo = 'Clientes';
require 'views/layouts/header.php';
?>

<h2>Clientes</h2>
<hr>

<?php if ($guardado): ?>
<div class="alert alert-success">Cliente guardado correctamente.</div>
<?php endif; ?>

<!-- formulario para agregar cliente -->
<div class="card mb-4">
    <div class="card-header">Agregar Cliente</div>
    <div class="card-body">
        <form method="POST" action="<?php echo $BASE_URL; ?>?controller=cliente">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Apellido Paterno</label>
                        <input type="text" name="ap_paterno" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Telefono</label>
                        <input type="text" name="telefono" class="form-control" required>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Contrasena</label>
                        <input type="password" name="contrasena" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Direccion</label>
                        <input type="text" name="direccion" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Codigo Postal</label>
                        <input type="text" name="cp" class="form-control" required>
                    </div>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>
    </div>
</div>

<!-- tabla de clientes -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        Lista de Clientes
        <a href="<?php echo $BASE_URL; ?>?controller=cliente&action=reporte" class="btn btn-sm btn-danger">
            <i class="fas fa-file-pdf"></i> Reporte PDF
        </a>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Telefono</th>
                    <th>Direccion</th>
                    <th>CP</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?php echo $c['Id_cliente']; ?></td>
                    <td><?php echo htmlspecialchars($c['Nombre']); ?></td>
                    <td><?php echo htmlspecialchars($c['Ap_paterno']); ?></td>
                    <td><?php echo htmlspecialchars($c['Telefono']); ?></td>
                    <td><?php echo htmlspecialchars($c['Direccion']); ?></td>
                    <td><?php echo htmlspecialchars($c['CP']); ?></td>
                    <td>
                        <a href="<?php echo $BASE_URL; ?>?controller=cliente&action=editar&id=<?php echo $c['Id_cliente']; ?>"
                           class="btn btn-sm btn-warning">Editar</a>
                        <a href="<?php echo $BASE_URL; ?>?controller=cliente&action=eliminar&id=<?php echo $c['Id_cliente']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Seguro que quieres eliminar este cliente?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>
