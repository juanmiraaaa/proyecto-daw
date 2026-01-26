<?php
require_once 'bd.php';

class FacturasModelo extends BD
{
    public $id;
    public $cliente_id;
    public $numero;
    public $fecha;

    public $filas = null;

    public function Insertar()
    {
        $sql = "INSERT INTO facturas (cliente_id, numero, fecha)
                 VALUES ('$this->cliente_id', '$this->numero', '$this->fecha')";
        return $this->_ejecutar($sql);
    }

    public function Modificar()
    {
        $sql = "UPDATE facturas 
                 SET cliente_id='$this->cliente_id', numero='$this->numero', fecha='$this->fecha'
                 WHERE id=$this->id";
        return $this->_ejecutar($sql);
    }

    public function Borrar()
    {
        $sql = "DELETE FROM facturas WHERE id=$this->id";
        return $this->_ejecutar($sql);
    }

    public function Seleccionar()
    {
        // CORRECCIÓN CLAVE: JOIN con clientes para obtener el nombre
        $sql = "SELECT 
                    f.*, 
                    c.nombre AS cliente_nombre, 
                    c.apellidos AS cliente_apellidos
                FROM facturas f
                LEFT JOIN clientes c ON f.cliente_id = c.id";

        if ($this->id != 0) {
            $sql .= " WHERE f.id=$this->id";
        }

        $this->filas = $this->_consultar($sql);

        if ($this->filas == null) {
            return false;
        }

        if ($this->id != 0) {
            $this->cliente_id = $this->filas[0]->cliente_id;
            $this->numero = $this->filas[0]->numero;
            $this->fecha = $this->filas[0]->fecha;
        }

        return true;
    }

    public function SeleccionarPorCliente($cliente_id)
    {
        $sql = "SELECT * FROM facturas WHERE cliente_id=$cliente_id";
        $this->filas = $this->_consultar($sql);
        return $this->filas != null;
    }
}
?>