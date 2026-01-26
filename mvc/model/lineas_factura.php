<?php
require_once 'bd.php';

class LineasFacturaModelo extends BD
{
    public $id;
    public $factura_id;
    public $referencia;
    public $descripcion;
    public $cantidad;
    public $precio;
    public $iva;
    public $importe;

    public $filas = null;

    public function Insertar()
    {
        $sql = "INSERT INTO lineas_factura 
                (factura_id, referencia, descripcion, cantidad, precio, iva, importe)
                VALUES 
                ('$this->factura_id', '$this->referencia', '$this->descripcion', '$this->cantidad', '$this->precio', '$this->iva', '$this->importe')";
        return $this->_ejecutar($sql);
    }

    public function Modificar()
    {
        $sql = "UPDATE lineas_factura 
                SET referencia='$this->referencia',
                    descripcion='$this->descripcion',
                    cantidad='$this->cantidad',
                    precio='$this->precio',
                    iva='$this->iva',
                    importe='$this->importe'
                WHERE id=$this->id";
        return $this->_ejecutar($sql);
    }

    public function Borrar()
    {
        $sql = "DELETE FROM lineas_factura WHERE id=$this->id";
        return $this->_ejecutar($sql);
    }

    public function SeleccionarPorFactura()
    {
        $sql = "SELECT * FROM lineas_factura WHERE factura_id=$this->factura_id";
        $this->filas = $this->_consultar($sql);
        return $this->filas != null;
    }

    public function Seleccionar()
    {
        $sql = "SELECT * FROM lineas_factura";
        if ($this->id != 0)
            $sql .= " WHERE id=$this->id";
        $this->filas = $this->_consultar($sql);
        if ($this->filas == null)
            return false;
        if ($this->id != 0) {
            $this->factura_id = $this->filas[0]->factura_id;
            $this->referencia = $this->filas[0]->referencia;
            $this->descripcion = $this->filas[0]->descripcion;
            $this->cantidad = $this->filas[0]->cantidad;
            $this->precio = $this->filas[0]->precio;
            $this->iva = $this->filas[0]->iva;
            $this->importe = $this->filas[0]->importe;
        }
        return true;
    }
}
?>