<?php
require_once 'bd.php';

class ClientesModelo extends BD
{
    // Campos de la tabla.
    public $id;
    public $nombre;
    public $email;
    public $apellidos;
    public $fecha_nacimiento;
    public $contrasenya;
    public $direccion;
    public $cp;
    public $poblacion;
    public $provincia;
    public $forma_pago;

    public $filas = null;

    public function Insertar()
    {
        $fecha = $this->fecha_nacimiento;
        $pass = password_hash($this->contrasenya, PASSWORD_DEFAULT);

        $sql = "INSERT INTO clientes 
    (id, nombre, email, apellidos, fecha_nacimiento, contrasenya, direccion, cp, poblacion, provincia, formapago) 
    VALUES 
    (default, '$this->nombre', '$this->email', '$this->apellidos', '$fecha', '$pass', '$this->direccion', '$this->cp', '$this->poblacion', '$this->provincia', '$this->forma_pago')";

        return $this->_ejecutar($sql);
    }


    public function Modificar()
    {
        $fecha = $this->fecha_nacimiento; // ya en formato 'YYYY-MM-DD'
        $pass = password_hash($this->contrasenya, PASSWORD_DEFAULT);

        $sql = "UPDATE clientes
            SET nombre='$this->nombre',
                email='$this->email',
                apellidos='$this->apellidos',
                fecha_nacimiento='$fecha',
                contrasenya='$pass',
                direccion='$this->direccion',
                cp='$this->cp',
                poblacion='$this->poblacion',
                provincia='$this->provincia',
                formapago='$this->forma_pago'
            WHERE id=$this->id";

        return $this->_ejecutar($sql);
    }

    public function Borrar()
    {
        $sql = "DELETE FROM clientes WHERE id=$this->id";
        return $this->_ejecutar($sql);
    }
    public function Seleccionar()
    {
        $sql = 'SELECT * FROM clientes';
        // Si me han pasado un id, obtenemos solo el registro indicado.
        if ($this->id != 0)
            $sql .= " WHERE id=$this->id";
        $this->filas = $this->_consultar($sql);
        if ($this->filas == null)
            return false;
        if ($this->id != 0) {
            // Guardamos los campos en las propiedades.
            $this->nombre = $this->filas[0]->nombre;
            $this->email = $this->filas[0]->email;
            $this->forma_pago = $this->filas[0]->formapago;
        }
        return true;
    }
}
?>