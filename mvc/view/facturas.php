<?php require("layout/header.php"); ?>
<h1>FACTURAS</h1>
<br />
<table class="table table-striped table-hover" id="tabla">
    <thead>
        <tr class="text-center">
            <th>Id</th>
            <th>Cliente</th>
            <th>Número</th>
            <th>Fecha</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        <?php if ($facturas->filas):
            foreach ($facturas->filas as $fila): ?>
                <tr>
                    <td><?php echo $fila->id; ?></td>
                    <td><?php echo $fila->cliente_id; ?></td>
                    <td><?php echo $fila->numero; ?></td>
                    <td><?php echo $fila->fecha; ?></td>
                    <td style="text-align:right;">
                        <a href="index.php?c=facturas&m=editar&id=<?php echo $fila->id; ?>">
                            <button class="btn btn-success btn-sm">Editar</button>
                        </a>
                        <a href="index.php?c=facturas&m=borrar&id=<?php echo $fila->id; ?>"
                            onclick="return confirm('¿Seguro de borrar la factura <?php echo $fila->id; ?>?');">
                            <button class="btn btn-danger btn-sm">Borrar</button>
                        </a>
                        <a href="index.php?c=lineas_factura&m=listar&id_factura=<?php echo $fila->id; ?>">
                            <button class="btn btn-secondary btn-sm">Ver líneas</button>
                        </a>
                        <a href="index.php?c=recibos&m=recibos&id_factura=<?php echo $fila->id; ?>">
                            <button class="btn btn-warning btn-sm">Generar Recibos</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5">
                <a href="index.php?c=facturas&m=nuevo">
                    <button class="btn btn-primary btn-sm">Nueva Factura</button>
                </a>

                <a href="index.php?c=facturas&m=exportarCsv">
                    <button type="button" class="btn btn-info">Exportar CSV</button>
                </a>
                <a href="index.php?c=facturas&m=exportarJson">
                    <button type="button" class="btn btn-success">Exportar JSON</button>
                </a>
                <!-- boton Recibos, este boton llamara al metodo recibos del controlador de recibos-->
                <a href="index.php?c=recibos&m=recibos">
                    <button type="button" class="btn btn-warning">Recibos</button>
                </a>
              
            </td>
        </tr>
    </tfoot>
</table>
<?php require("layout/footer.php"); ?>