<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once("model/lineas_factura.php");
require_once("model/articulos.php");
require_once("model/facturas.php");

class LineasFacturaControlador
{
    function listar()
    {
        $id_factura = $_GET['id_factura'];
        $lineas = new LineasFacturaModelo();
        $lineas->factura_id = $id_factura;
        $lineas->SeleccionarPorFactura();
        require_once("view/lineas_factura.php");
    }

    function mantenimiento()
    {
        $opcion = isset($_GET['id']) ? 'EDITAR' : 'NUEVO';
        $linea = new LineasFacturaModelo();
        $linea->factura_id = $_GET['factura_id'] ?? 0;

        $articulos = new ArticulosModelo();
        $articulos->Seleccionar();

        $facturasList = new FacturasModelo();
        $facturasList->Seleccionar();

        if ($opcion == 'EDITAR') {
            $linea->id = $_GET['id'];
            $linea->Seleccionar();
        }

        require_once("view/lineas_facturamantenimiento.php");
    }

    function insertar()
    {
        $linea = new LineasFacturaModelo();

        $articulo_id = $_POST['articulo_id'];

        $articulo = new ArticulosModelo();
        $articulo->id = $articulo_id;
        $articulo->Seleccionar();

        $linea->factura_id = $_POST['factura_id'];
        $linea->referencia = $articulo->referencia;
        $linea->descripcion = $articulo->descripcion;

        $linea->cantidad = $_POST['cantidad'];
        $linea->precio = $_POST['precio'];
        $linea->iva = $_POST['iva'];
        $linea->importe = $_POST['importe'];

        $linea->Insertar();
        header("location:index.php?c=lineas_factura&m=listar&id_factura=" . $linea->factura_id);
    }

    function modificar()
    {
        $linea = new LineasFacturaModelo();
        $linea->id = $_GET['id'];

        $articulo_id = $_POST['articulo_id'];

        $articulo = new ArticulosModelo();
        $articulo->Seleccionar();

        $linea->factura_id = $_POST['factura_id'];
        $linea->referencia = $articulo->referencia;
        $linea->descripcion = $articulo->descripcion;

        $linea->cantidad = $_POST['cantidad'];
        $linea->precio = $_POST['precio'];
        $linea->iva = $_POST['iva'];
        $linea->importe = $_POST['importe'];

        $linea->Modificar();
        header("location:index.php?c=lineas_factura&m=listar&id_factura=" . $linea->factura_id);
    }

    function borrar()
    {
        $linea = new LineasFacturaModelo();
        $linea->id = $_GET['id'];
        $factura_id = $_GET['factura_id'];
        $linea->Borrar();
        header("location:index.php?c=lineas_factura&m=listar&id_factura=$factura_id");
    }

    function Exportar()
    {
        $lineas = new LineasFacturaModelo();

        $lineas->Seleccionar();
        $rutaFichero = 'lineas_facturas.csv';

        try {
            $fichero = fopen($rutaFichero, "w");

            foreach ($lineas->filas as $fila) {

                $cadena = "$fila->id#$fila->factura_id#$fila->referencia#$fila->descripcion#$fila->cantidad#$fila->precio#$fila->iva#$fila->importe\n";
                fputs($fichero, $cadena);
            }

        } finally {
            fclose($fichero);

        }

        $rutaFichero = 'lineas_facturas.csv';
        $fichero = basename($rutaFichero);
        header("Content-Type: application/octet-stream");
        header("Content-Length: " . filesize($rutaFichero));
        header("Content-Disposition: attachment; filename=\"$fichero\"");

        readfile($rutaFichero);
    }
}
?>