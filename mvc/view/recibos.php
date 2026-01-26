<?php require("layout/header.php"); ?>
<h1>RECIBOS</h1>
<br />
<table class="table table-striped table-hover" id="tabla">
    <thead>
        <tr class="text-center">
            <th>Id</th>
            <th>Factura Id</th>
            <th>Fecha</th>
            <th>Importe</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($recibos->filas):
            foreach ($recibos->filas as $fila): ?>
                <tr>
                    <td><?php echo $fila->recibo_id; ?></td>
                    <td><?php echo $fila->factura_id; ?></td>
                    <td><?php echo $fila->fecha; ?></td>
                    <td><?php echo $fila->importe; ?></td>
                    <td style="text-align:right;">
                        <a href="index.php?c=recibos&m=editar&id=<?php echo $fila->recibo_id; ?>">
                            <button class="btn btn-success btn-sm">Editar</button>
                        </a>
                        <a href="index.php?c=recibos&m=borrar&id=<?php echo $fila->recibo_id; ?>"
                            onclick="return confirm('¿Seguro de borrar el recibo <?php echo $fila->recibo_id; ?>?');">
                            <button class="btn btn-danger btn-sm">Borrar</button>
                        </a>
                        <a href="index.php?c=recibos&m=imprimir&id=<?php echo $fila->recibo_id; ?>">
                            <button class="btn btn-info btn-sm">Imprimir</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5">
                <a href="index.php?c=recibos&m=nuevo">
                    <button class="btn btn-primary btn-sm">Nuevo Recibo</button>
                </a>
            </td>
        </tr>
    </tfoot>
</table>
<?php require("layout/footer.php"); ?>
