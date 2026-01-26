<?php require("layout/header.php"); ?>

<h1>Líneas de Factura</h1>
<h2><?php echo ($opcion == 'EDITAR' ? 'Modificar línea' : 'Nueva línea'); ?></h2>

<form
    action="<?php echo 'index.php?c=lineas_factura&m=' . ($opcion == 'EDITAR' ? 'modificar&id=' . $linea->id : 'insertar'); ?>"
    method="POST">

    <!-- SELECT FACTURA -->
    <label for="factura_id">Factura</label>
    <select class="form-control" name="factura_id" id="factura_id" required>
        <?php if (isset($facturasList) && $facturasList->filas): ?>
            <?php foreach ($facturasList->filas as $f): ?>
                <option value="<?php echo $f->id; ?>" <?php echo ($opcion == 'EDITAR' && $linea->factura_id == $f->id ? 'selected' : ''); ?>>
                    <?php echo $f->id . " - " . $f->numero; ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
    <br>

    <!-- SELECT ARTÍCULO -->
    <label for="articulo_id">Artículo</label>
    <select class="form-control" name="articulo_id" id="articulo_id" required>
        <?php if (isset($articulos) && $articulos->filas): ?>

            <?php foreach ($articulos->filas as $a): ?>
                <option value="<?php echo $a->id; ?>" <?php echo ($opcion == 'EDITAR' && $linea->id == $a->id ? 'selected' : ''); ?>>
                    <?php echo $a->id . " - " . $a->referencia . " - " . $a->descripcion; ?>
                </option>
            <?php endforeach; ?>
        <?php endif; ?>
    </select>
    <br>

    <!-- CAMPOS RESTANTES -->
    <label for="descripcion">Descripción</label>
    <input type="text" name="descripcion" id="descripcion" class="form-control"
        value="<?php echo ($opcion == 'EDITAR' ? $linea->descripcion : ''); ?>" required>
    <br>

    <label for="cantidad">Cantidad</label>
    <input type="number" step="0.001" name="cantidad" id="cantidad" class="form-control"
        value="<?php echo ($opcion == 'EDITAR' ? $linea->cantidad : ''); ?>" required>
    <br>

    <label for="precio">Precio</label>
    <input type="number" step="0.01" name="precio" id="precio" class="form-control"
        value="<?php echo ($opcion == 'EDITAR' ? $linea->precio : ''); ?>" required>
    <br>

    <label for="iva">IVA (%)</label>
    <input type="number" step="0.01" name="iva" id="iva" class="form-control"
        value="<?php echo ($opcion == 'EDITAR' ? $linea->iva : ''); ?>" required>
    <br>

    <label for="importe">Importe</label>
    <input type="number" step="0.01" name="importe" id="importe" class="form-control"
        value="<?php echo ($opcion == 'EDITAR' ? $linea->importe : ''); ?>" required>
    <br>

    <!-- BOTONES -->
    <button type="submit" class="btn btn-primary">Aceptar</button>
    <a href="index.php?c=lineas_factura&m=listar&id_factura=<?php echo $linea->factura_id; ?>">
        <button type="button" class="btn btn-outline-secondary">Cancelar</button>
    </a>

</form>

<?php require("layout/footer.php"); ?>