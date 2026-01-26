<?php require("layout/header.php"); ?>
<h1>CLIENTES</h1>
<br />
<h2><?php echo ($opcion == 'EDITAR' ? 'MODIFICAR' : 'NUEVO'); ?></h2>
<form action="<?php echo 'index.php?c=clientes&m=' .
    ($opcion == 'EDITAR' ? 'modificar&id=' . $cliente->id : 'insertar'); ?>" method="POST">
    <label for="nombre" class="form-label">Nombre</label>
    <input type="text" class="form-control" name="nombre" id="nombre"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->nombre : ''); ?>" required />
    <br />
    <label for="apellidos" class="form-label">Apellidos</label>
    <input type="text" class="form-control" name="apellidos" id="apellidos"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->apellidos : ''); ?>" required />
    <br />

    <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
    <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->fecha_nacimiento : ''); ?>" required />
    <br />

    <label for="contrasenya" class="form-label">Contraseña</label>
    <input type="password" class="form-control" name="contrasenya" id="contrasenya" value="" <?php echo ($opcion == 'NUEVO' ? 'required' : ''); ?> />
    <br />

    <label for="direccion" class="form-label">Dirección</label>
    <input type="text" class="form-control" name="direccion" id="direccion"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->direccion : ''); ?>" />
    <br />

    <label for="cp" class="form-label">Código Postal</label>
    <input type="text" class="form-control" name="cp" id="cp"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->cp : ''); ?>" />
    <br />

    <label for="poblacion" class="form-label">Población</label>
    <input type="text" class="form-control" name="poblacion" id="poblacion"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->poblacion : ''); ?>" />
    <br />

    <label for="provincia" class="form-label">Provincia</label>
    <input type="text" class="form-control" name="provincia" id="provincia"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->provincia : ''); ?>" />
    <br />

    <label for="forma_pago" class="form-label">Forma de pago</label>
    <select class="form-select" name="forma_pago" id="forma_pago">
        <option value="1" <?php echo (isset($cliente->forma_pago) && $cliente->forma_pago == 1) ? 'selected' : ''; ?>>Contado</option>
        <option value="2" <?php echo (isset($cliente->forma_pago) && $cliente->forma_pago == 2) ? 'selected' : ''; ?>>Recibido 30 días</option>
        <option value="3" <?php echo (isset($cliente->forma_pago) && $cliente->forma_pago == 3) ? 'selected' : ''; ?>>Recibido 30 y 60 días</option>
    </select>
    <br />

    <label for="email" class="form-label">Email</label>
    <input type="text" class="form-control" name="email" id="email"
        value="<?php echo ($opcion == 'EDITAR' ? $cliente->email : ''); ?>" required />
    <br />
    <button type="submit" class="btn btn-primary">Aceptar</button>
    <a href="<?php echo URLSITE . '?c=clientes'; ?>">
        <button type="button" class="btn btn-outline-secondary float-end">Cancelar</button>
    </a>
</form>
<?php require("layout/footer.php"); ?>