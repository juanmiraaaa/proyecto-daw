<?php require("layout/header.php"); ?>
<h1>CLIENTES</h1>
<br />
<table class="table table-striped table-hover" id="tabla">
    <thead>
        <tr class="text-center">
            <th>Id</th>
            <th>Nombre</th>
            <th>Apellidos</th>
            <th>Email</th>
            <th>Fecha nac.</th>
            <th>Dirección</th>
            <th>CP</th>
            <th>Población</th>
            <th>Provincia</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($clientes->filas):
            foreach ($clientes->filas as $fila):
                ?>
                <tr>
                    <td><?php echo $fila->id; ?></td>
                    <td><?php echo $fila->nombre; ?></td>
                    <td><?php echo $fila->apellidos; ?></td>
                    <td><?php echo $fila->email; ?></td>
                    <td><?php echo $fila->fecha_nacimiento; ?></td>
                    <td><?php echo $fila->direccion; ?></td>
                    <td><?php echo $fila->cp; ?></td>
                    <td><?php echo $fila->poblacion; ?></td>
                    <td><?php echo $fila->provincia; ?></td>
                    <td style="text-align:right;">
                        <a href="index.php?c=clientes&m=editar&id=<?php echo $fila->id; ?>">
                            <button type="button" class="btn btn-success btn-sm">Editar</button>
                        </a>
                        <a href="index.php?c=clientes&m=borrar&id=<?php echo $fila->id; ?>">
                            <button type="button" class="btn btn-danger btn-sm borrar"
                                onclick="return confirm('¿Estás seguro de borrar el registro <?php echo $fila->id; ?>?');">Borrar</button>
                        </a>
                        <a href="index.php?c=facturas&m=verPorCliente&id=<?php echo $fila->id; ?>">
                            <button type="button" class="btn btn-info btn-sm">Ver facturas</button>
                        </a>

                    </td>
                </tr>
                <?php
            endforeach;
        endif;
        ?>

         
    </tbody>

    <tfoot>
        <tr>
            <td colspan="10">
                <a href="index.php?c=clientes&m=nuevo">
                    <button type="button" class="btn btn-primary">Nuevo</button>
                </a>
                <a href="index.php?c=clientes&m=exportarCsv">
                    <button type="button" class="btn btn-info">Exportar CSV</button>
                </a>
                <a href="index.php?c=clientes&m=exportarJson">
                    <button type="button" class="btn btn-success">Exportar JSON</button>
                </a>
            </td>
        </tr>
    </tfoot>
</table>
<?php require("layout/footer.php"); ?>

