<?php
$titulo = 'Prendas';
require 'views/layouts/header.php';
?>

<h2>Prendas</h2>
<hr>

<?php if ($guardado): ?>
<div class="alert alert-success">Prenda guardada correctamente.</div>
<?php endif; ?>

<!-- formulario -->
<div class="card mb-4">
    <div class="card-header">Agregar Prenda</div>
    <div class="card-body">
        <form method="POST" action="<?php echo $BASE_URL; ?>?controller=prenda">
            <div class="row">
                <div class="col-md-5">
                    <div class="form-group">
                        <label>Nombre de la Prenda</label>
                        <input type="text" name="prendas" class="form-control" placeholder="Ej: Camisa" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Numero de Piezas</label>
                        <input type="number" name="num_piezas" class="form-control" placeholder="0" min="0" required>
                    </div>
                </div>
                <div class="col-md-2" style="display:flex; align-items:flex-end;">
                    <button type="submit" class="btn btn-primary mb-3">Guardar</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- tabla -->
<div class="card">
    <div class="card-header">Lista de Prendas</div>
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Prenda</th>
                    <th>Num. Piezas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($prendas as $p): ?>
                <tr>
                    <td><?php echo $p['Id_prendas']; ?></td>
                    <td><?php echo htmlspecialchars($p['Prendas']); ?></td>
                    <td><?php echo $p['Num_piezas']; ?></td>
                    <td>
                        <a href="<?php echo $BASE_URL; ?>?controller=prenda&action=editar&id=<?php echo $p['Id_prendas']; ?>"
                           class="btn btn-sm btn-warning">Editar</a>
                        <a href="<?php echo $BASE_URL; ?>?controller=prenda&action=eliminar&id=<?php echo $p['Id_prendas']; ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Seguro que quieres eliminar esta prenda?')">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>
