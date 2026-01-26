<?php require("layout/header.php"); ?>
<h1>ARTÍCULOS</h1>
<br />
<table class="table table-striped table-hover" id="tabla">
    <thead>
        <tr class="text-center">
            <th>Id</th>
            <th>Referencia</th>
            <th>Descripción</th>
            <th>Precio</th>
            <th>IVA</th>
            <th style="text-align:right;">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($articulos->filas): ?>
            <?php foreach ($articulos->filas as $fila): ?>
                <tr>
                    <td><?php echo $fila->id; ?></td>
                    <td><?php echo $fila->referencia; ?></td>
                    <td><?php echo $fila->descripcion; ?></td>
                    <td><?php echo $fila->precio; ?></td>
                    <td><?php echo $fila->tipo_iva; ?></td>
                    <td style="text-align:right;">
                        <a href="index.php?c=articulos&m=editar&id=<?php echo $fila->id; ?>">
                            <button type="button" class="btn btn-success btn-sm">Editar</button>
                        </a>
                        <a href="index.php?c=articulos&m=borrar&id=<?php echo $fila->id; ?>"
                            onclick="return confirm('¿Estás seguro de borrar el registro <?php echo $fila->id; ?>?');">
                            <button type="button" class="btn btn-danger btn-sm borrar">Borrar</button>
                        </a>
                        <!-- Nota: Este botón parece incorrecto para Artículos, pero lo mantengo ya que estaba en tu código original. -->
                        <a href="index.php?c=facturas&m=verPorCliente&id=<?php echo $fila->id; ?>">
                            <button type="button" class="btn btn-info btn-sm">Ver facturas</button>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6">
                <a href="index.php?c=articulos&m=nuevo" class="btn btn-primary">Nuevo</a>
                <a href="index.php?c=articulos&m=exportar" class="btn btn-success">Exportar</a>
            </td>
        </tr>
    </tfoot>
</table>
<?php require("layout/footer.php"); ?>