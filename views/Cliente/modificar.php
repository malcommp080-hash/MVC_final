<?php
$titulo = 'Editar Cliente';
require 'views/layouts/header.php';
?>

<h2>Editar Cliente</h2>
<hr>

<div class="card">
    <div class="card-body">
        <form method="POST" action="<?php echo $BASE_URL; ?>?controller=cliente&action=actualizar">
            <input type="hidden" name="id" value="<?php echo $cliente['Id_cliente']; ?>">

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo htmlspecialchars($cliente['Nombre']); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Apellido Paterno</label>
                        <input type="text" name="ap_paterno" class="form-control" value="<?php echo htmlspecialchars($cliente['Ap_paterno']); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Telefono</label>
                        <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($cliente['Telefono']); ?>">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Nueva Contrasena (dejar vacio para no cambiar)</label>
                        <input type="password" name="contrasena" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Direccion</label>
                        <input type="text" name="direccion" class="form-control" value="<?php echo htmlspecialchars($cliente['Direccion']); ?>">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Codigo Postal</label>
                        <input type="text" name="cp" class="form-control" value="<?php echo htmlspecialchars($cliente['CP']); ?>">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="<?php echo $BASE_URL; ?>?controller=cliente" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>
