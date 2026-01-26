<?php require("layout/header.php"); ?>

<?php
// CORRECCIÓN DE EMERGENCIA: Define variables si el controlador no lo hizo
if (!isset($opcion)) {
    $opcion = 'NUEVO';
}
// Asegurar que $factura exista para que las líneas 5 y 7 no fallen en modo NUEVO
if (!isset($factura)) {
    // Inicializa un objeto con propiedades vacías, o un valor por defecto si es necesario
    $factura = (object) ['id' => '', 'cliente_id' => '', 'numero' => '', 'fecha' => ''];
}
?>

<h1><?php echo $opcion == 'EDITAR' ? 'Editar Factura' : 'Nueva Factura'; ?></h1>

<form action="<?php echo 'index.php?c=facturas&m=' .
    ($opcion == 'EDITAR' ? 'modificar&id=' . $factura->id : 'insertar'); ?>" method="POST">

    <label for="cliente_id" class="form-label">Cliente</label>
    <select class="form-control" name="cliente_id" id="cliente_id" required>
        <option value="">Seleccione un cliente</option>
        <?php foreach ($clientes->filas as $cliente): ?>
            <option value="<?php echo $cliente->id; ?>" <?php echo ($opcion == 'EDITAR' && $factura->cliente_id == $cliente->id) ? 'selected' : ''; ?>>
                <?php echo $cliente->nombre . ' ' . $cliente->apellidos . ' (' . $cliente->email . ')'; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br />

    <label for="numero" class="form-label">Número de Factura</label>
    <input type="text" class="form-control" name="numero" id="numero"
        value="<?php echo $opcion == 'EDITAR' ? $factura->numero : ''; ?>" required />
    <br />

    <label for="fecha" class="form-label">Fecha</label>
    <input type="date" class="form-control" name="fecha" id="fecha"
        value="<?php echo $opcion == 'EDITAR' ? $factura->fecha : ''; ?>" required />
    <br />

    <button type="submit" class="btn btn-primary">Aceptar</button>

    <a href="<?php echo URLSITE . '?c=facturas'; ?>">
        <button type="button" class="btn btn-outline-secondary float-end">Cancelar</button>
    </a>
</form>
<?php require("layout/footer.php"); ?>