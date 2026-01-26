<?php require("layout/header.php"); ?>

<h1>Líneas de Factura</h1>

<a href="index.php?c=lineas_factura&m=mantenimiento&factura_id=<?php echo $_GET['id_factura']; ?>"
    class="btn btn-primary">Nueva línea</a>
<br><br>

<?php if ($lineas->filas): ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr class="text-center">
                <th>ID</th>
                <th>Referencia</th>
                <th>Descripción</th>
                <th>Cantidad</th>
                <th>Precio</th>
                <th>IVA</th>
                <th>Importe</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lineas->filas as $fila): ?>
                <tr>
                    <td><?php echo $fila->id; ?></td>
                    <td><?php echo $fila->referencia; ?></td>
                    <td><?php echo $fila->descripcion; ?></td>
                    <td><?php echo $fila->cantidad; ?></td>
                    <td><?php echo $fila->precio; ?></td>
                    <td><?php echo $fila->iva; ?></td>
                    <td><?php echo $fila->importe; ?></td>
                    <td>
                        <a href="index.php?c=lineas_factura&m=mantenimiento&factura_id=<?php echo $_GET['id_factura']; ?>&id=<?php echo $fila->id; ?>"
                            class="btn btn-success btn-sm">Editar</a>
                        <a href="index.php?c=lineas_factura&m=borrar&id=<?php echo $fila->id; ?>&factura_id=<?php echo $_GET['id_factura']; ?>"
                            class="btn btn-danger btn-sm"
                            onclick="return confirm('¿Seguro de borrar la línea <?php echo $fila->id; ?>?');">Borrar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else: ?>
    <p>No hay líneas para esta factura.</p>
<?php endif; ?>

<a href="index.php?c=facturas" class="btn btn-secondary">Volver a facturas</a>

<a href="index.php?c=lineas_factura&m=Exportar&factura_id=<?php echo $_GET['id_factura']; ?>">
    <button type="button" class="btn btn-success">Exportar Líneas</button>
</a>

<?php require("layout/footer.php"); ?>