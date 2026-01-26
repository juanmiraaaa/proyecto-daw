<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once("model/facturas.php");
require_once("model/lineas_factura.php");
require_once("model/clientes.php");

class FacturasControlador
{
    function index() // Eliminado 'static' para consistencia
    {
        $facturas = new FacturasModelo();
        $facturas->Seleccionar();
        require_once("view/facturas.php");
    }

    function Nuevo()
    {
        $opcion = 'NUEVO';
        // CORRECCIÓN 1: Inicializar $factura para evitar 'Undefined variable' en la vista.
        $factura = new FacturasModelo();

        // Obtener lista de clientes para el desplegable
        $clientes = new ClientesModelo();
        $clientes->Seleccionar();

        require_once("view/facturasmantenimiento.php");
    }

    function Insertar()
    {
        $factura = new FacturasModelo();
        $factura->cliente_id = $_POST['cliente_id'];
        $factura->numero = $_POST['numero'];
        $factura->fecha = $_POST['fecha'];

        if ($factura->Insertar() == 1)
            header("location:" . URLSITE . '?c=facturas');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $factura->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Editar()
    {
        $factura = new FacturasModelo();
        $factura->id = $_GET['id'];
        $opcion = 'EDITAR';

        // Obtener lista de clientes para el desplegable
        $clientes = new ClientesModelo();
        $clientes->Seleccionar();

        if ($factura->Seleccionar())
            require_once("view/facturasmantenimiento.php");
        else {
            $_SESSION["CRUDMVC_ERROR"] = $factura->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    // ... (Modificar, Borrar, porCliente, verLineas quedan igual) ...
    function Modificar()
    {
        $factura = new FacturasModelo();
        $factura->id = $_GET['id'];
        $factura->cliente_id = $_POST['cliente_id'];
        $factura->numero = $_POST['numero'];
        $factura->fecha = $_POST['fecha'];

        if (($factura->Modificar() == 1) || ($factura->GetError() == ''))
            header("location:" . URLSITE . '?c=facturas');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $factura->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Borrar()
    {
        $factura = new FacturasModelo();
        $factura->id = $_GET['id'];

        if ($factura->Borrar() == 1)
            header("location:" . URLSITE . '?c=facturas');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $factura->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function porCliente()
    {
        $cliente_id = $_GET['id'];
        $facturas = new FacturasModelo();
        $facturas->SeleccionarPorCliente($cliente_id);
        require_once("view/facturas.php");
    }

    function verLineas()
    {
        $id_factura = $_GET['id'];
        $lineas = new LineasFacturaModelo();
        $lineas->factura_id = $id_factura;
        $lineas->SeleccionarPorFactura();
        require_once("view/lineas_factura.php");
    }


    function ExportarJson()
    {
        $facturas = new FacturasModelo();
        $facturas->Seleccionar();

        $json = json_encode($facturas->filas, JSON_PRETTY_PRINT);

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="facturas.json"');
        echo $json;
        exit;
    }

    function ExportarCsv()
    {
        $facturas = new FacturasModelo();
        $facturas->Seleccionar();
        $rutaFichero = 'facturas.csv';

        try {
            $fichero = fopen($rutaFichero, "w");

            // Header
            fputs($fichero, "ID;Cliente;Numero;Fecha\n");

            foreach ($facturas->filas as $fila) {
                $cadena = "$fila->id;$fila->cliente_nombre $fila->cliente_apellidos;$fila->numero;$fila->fecha\n";
                fputs($fichero, $cadena);
            }

        } finally {
            fclose($fichero);
        }

        $fichero = basename($rutaFichero);
        header("Content-Type: application/octet-stream");
        header("Content-Length: " . filesize($rutaFichero));
        header("Content-Disposition: attachment; filename=\"$fichero\"");

        readfile($rutaFichero);
        exit;
    }
}
?>