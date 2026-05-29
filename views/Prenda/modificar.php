<?php
$titulo = 'Editar Prenda';
require 'views/layouts/header.php';
?>

<h2>Editar Prenda</h2>
<hr>

<div class="card" style="max-width:400px">
    <div class="card-body">
        <form method="POST" action="<?php echo $BASE_URL; ?>?controller=prenda&action=actualizar">
            <input type="hidden" name="id" value="<?php echo $prenda['Id_prendas']; ?>">

            <div class="form-group">
                <label>Nombre Prenda</label>
                <input type="text" name="prendas" class="form-control" value="<?php echo htmlspecialchars($prenda['Prendas']); ?>">
            </div>
            <div class="form-group">
                <label>Num. Piezas</label>
                <input type="number" name="num_piezas" class="form-control" value="<?php echo $prenda['Num_piezas']; ?>" min="0">
            </div>

            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="<?php echo $BASE_URL; ?>?controller=prenda" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php require 'views/layouts/footer.php'; ?>
