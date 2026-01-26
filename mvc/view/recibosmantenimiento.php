<?php require("layout/header.php"); ?>
<h1>RECIBOS</h1>
<br />
<h2><?php echo ($opcion == 'EDITAR' ? 'MODIFICAR' : 'NUEVO'); ?></h2>
<form action="<?php echo 'index.php?c=recibos&m=' .
    ($opcion == 'EDITAR' ? 'modificar&id=' . $recibo->recibo_id : 'insertar'); ?>" method="POST">
    
    <label for="factura_id" class="form-label">Factura ID</label>
    <input type="number" class="form-control" name="factura_id" id="factura_id"
        value="<?php echo ($opcion == 'EDITAR' ? $recibo->factura_id : ''); ?>" required />
    <br />

    <label for="fecha" class="form-label">Fecha</label>
    <input type="date" class="form-control" name="fecha" id="fecha"
        value="<?php echo ($opcion == 'EDITAR' ? $recibo->fecha : ''); ?>" required />
    <br />

    <label for="importe" class="form-label">Importe</label>
    <input type="number" step="0.01" class="form-control" name="importe" id="importe"
        value="<?php echo ($opcion == 'EDITAR' ? $recibo->importe : ''); ?>" required />
    <br />

    <button type="submit" class="btn btn-primary">Aceptar</button>
    <a href="<?php echo URLSITE . '?c=recibos&m=recibos'; ?>">
        <button type="button" class="btn btn-outline-secondary float-end">Cancelar</button>
    </a>
</form>
<?php require("layout/footer.php"); ?>
