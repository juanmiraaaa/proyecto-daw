<?php
require_once 'bd.php';

class RecibosModelo extends BD
{
    public $recibo_id;
    public $factura_id;
    public $fecha;
    public $importe;

    public $filas = null;

    public function Insertar()
    {
        $sql = "INSERT INTO recibos (recibo_id, factura_id, fecha, importe) 
                VALUES (default, '$this->factura_id', '$this->fecha', '$this->importe')";
        return $this->_ejecutar($sql);
    }

    public function Modificar()
    {
        $sql = "UPDATE recibos SET 
                factura_id='$this->factura_id', 
                fecha='$this->fecha', 
                importe='$this->importe' 
                WHERE recibo_id=$this->recibo_id";
        return $this->_ejecutar($sql);
    }

    public function Borrar()
    {
        $sql = "DELETE FROM recibos WHERE recibo_id=$this->recibo_id";
        return $this->_ejecutar($sql);
    }

    public function Seleccionar()
    {
        $sql = "SELECT * FROM recibos";
        if ($this->recibo_id != 0) {
            $sql .= " WHERE recibo_id=$this->recibo_id";
        }
        $this->filas = $this->_consultar($sql);
        if ($this->filas == null) return false;
        
        if ($this->recibo_id != 0) {
            $this->factura_id = $this->filas[0]->factura_id;
            $this->fecha = $this->filas[0]->fecha;
            $this->importe = $this->filas[0]->importe;
        }
        return true;
    }
    public function SeleccionarPorFactura($factura_id)
    {
        $sql = "SELECT * FROM recibos WHERE factura_id=$factura_id";
        $this->filas = $this->_consultar($sql);
        return $this->filas != null;
    }
}
?>
