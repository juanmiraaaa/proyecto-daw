<?php
require_once 'bd.php'; // Asegúrate de que este archivo contiene la clase BD

class ArticulosModelo extends BD
{
    // Campos de la tabla (Propiedades públicas)
    public $id;
    public $referencia;
    public $descripcion;
    public $precio;
    public $tipo_iva;

    // Ejecuta la inserción en la base de datos
    public function Insertar()
    {
        $sql = "INSERT INTO articulos 
                (id, referencia, descripcion, precio, tipo_iva) 
                VALUES 
                (default, '$this->referencia', '$this->descripcion', '$this->precio', '$this->tipo_iva')";
        return $this->_ejecutar($sql);
    }

    // Ejecuta la modificación en la base de datos
    public function Modificar()
    {
        $sql = "UPDATE articulos
                SET referencia='$this->referencia',
                    descripcion='$this->descripcion',
                    precio='$this->precio',
                    tipo_iva='$this->tipo_iva'
                WHERE id=$this->id";
        return $this->_ejecutar($sql);
    }

    // Ejecuta el borrado en la base de datos
    public function Borrar()
    {
        $sql = "DELETE FROM articulos WHERE id=$this->id";
        return $this->_ejecutar($sql);
    }

    // Selecciona uno o todos los artículos
    public function Seleccionar()
    {
        $sql = 'SELECT * FROM articulos';

        if ($this->id != 0) {
            $sql .= " WHERE id=$this->id";
        }

        $this->filas = $this->_consultar($sql);

        if ($this->filas == null) {
            return false;
        }

        // Si se selecciona un solo registro, se cargan las propiedades
        if ($this->id != 0) {
            $this->referencia = $this->filas[0]->referencia;
            $this->descripcion = $this->filas[0]->descripcion;
            $this->precio = $this->filas[0]->precio;
            $this->tipo_iva = $this->filas[0]->tipo_iva;
        }
        return true;
    }
}
?>