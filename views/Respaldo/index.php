<?php
$titulo = 'Respaldo BD';
require 'views/layouts/header.php';
?>

<h2>Respaldo y Restauracion</h2>
<hr>

<!-- respaldo -->
<div class="card mb-4" style="max-width:500px">
    <div class="card-header">Descargar Respaldo</div>
    <div class="card-body">
        <p>Descarga un archivo .sql con todos los datos actuales.</p>
        <a href="<?php echo $BASE_URL; ?>?controller=respaldo&action=descargar" class="btn btn-success">
            <i class="fas fa-download"></i> Descargar Respaldo
        </a>
    </div>
</div>

<!-- mensajes -->
<?php if (!empty($mensaje)): ?>
<div class="alert alert-success"><?php echo $mensaje; ?></div>
<?php endif; ?>

<?php if (!empty($error)): ?>
<div class="alert alert-danger"><?php echo $error; ?></div>
<?php endif; ?>

<!-- restaurar -->
<div class="card" style="max-width:500px">
    <div class="card-header">Restaurar Base de Datos</div>
    <div class="card-body">
        <div class="alert alert-warning">
            <strong>Advertencia:</strong> Esto sobreescribira la base de datos actual.
        </div>
        <form method="POST" action="<?php echo $BASE_URL; ?>?controller=respaldo&action=restaurar" enctype="multipart/form-data">
            <div class="form-group">
                <label>Selecciona archivo .sql</label>
                <input type="file" name="archivo_sql" class="form-control-file" accept=".sql" required>
            </div>
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-upload"></i> Restaurar
            </button>
            <a href="<?php echo $BASE_URL; ?>?controller=dashboard" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>
