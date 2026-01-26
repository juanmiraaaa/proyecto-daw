<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once("model/recibos.php");
require_once("model/facturas.php");
require_once("model/lineas_factura.php");
require_once("model/clientes.php");

class RecibosControlador
{
    function recibos()
    {
        $recibos = new RecibosModelo();

        if (isset($_GET['id_factura'])) {
            $factura_id = $_GET['id_factura'];
            
            // Verificar si ya existen recibos para esta factura
            if (!$recibos->SeleccionarPorFactura($factura_id)) {
                
                 // 1. Obtener Factura
                 $factura = new FacturasModelo();
                 $factura->id = $factura_id;
                 if ($factura->Seleccionar()) {
                     
                     // 2. Obtener Cliente
                     $cliente = new ClientesModelo();
                     $cliente->id = $factura->cliente_id;
                     $cliente->Seleccionar();
                     
                     // 3. Calcular Total Factura
                     $lineas = new LineasFacturaModelo();
                     $lineas->factura_id = $factura_id;
                     $lineas->SeleccionarPorFactura();
                     $total = 0;
                     if ($lineas->filas) {
                         foreach ($lineas->filas as $fila) {
                             $total += $fila->importe;
                         }
                     }
                     
                     // 4. Generar Recibos según Forma de Pago
                     $forma_pago = $cliente->forma_pago;
                     $fecha_factura = $factura->fecha;
                     
                     if ($forma_pago == 1) { // Contado
                         $recibo = new RecibosModelo();
                         $recibo->factura_id = $factura_id;
                         $recibo->fecha = $fecha_factura;
                         $recibo->importe = $total;
                         $recibo->Insertar();
                     } elseif ($forma_pago == 2) { // 30 dias
                         $recibo = new RecibosModelo();
                         $recibo->factura_id = $factura_id;
                         $recibo->fecha = date('Y-m-d', strtotime($fecha_factura . ' + 30 days'));
                         $recibo->importe = $total;
                         $recibo->Insertar();
                     } elseif ($forma_pago == 3) { // 30 y 60 dias
                         // Recibo 1
                         $recibo1 = new RecibosModelo();
                         $recibo1->factura_id = $factura_id;
                         $recibo1->fecha = date('Y-m-d', strtotime($fecha_factura . ' + 30 days'));
                         $recibo1->importe = $total / 2;
                         $recibo1->Insertar();
                         
                         // Recibo 2
                         $recibo2 = new RecibosModelo();
                         $recibo2->factura_id = $factura_id;
                         $recibo2->fecha = date('Y-m-d', strtotime($fecha_factura . ' + 60 days'));
                         $recibo2->importe = $total / 2;
                         $recibo2->Insertar();
                     }
                 }
            }
        }

        $recibos->recibo_id = 0; // Reset for full list
        $recibos->Seleccionar();
        require_once("view/recibos.php");
    }

    function Nuevo()
    {
        $recibo = new RecibosModelo();
        $opcion = 'NUEVO';
        require_once("view/recibosmantenimiento.php");
    }

    function Insertar()
    {
        $recibo = new RecibosModelo();
        $recibo->factura_id = $_POST['factura_id'];
        $recibo->fecha = $_POST['fecha'];
        $recibo->importe = $_POST['importe'];

        if ($recibo->Insertar() == 1)
            header("location:" . URLSITE . '?c=recibos&m=recibos');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $recibo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Editar()
    {
        $recibo = new RecibosModelo();
        $recibo->recibo_id = $_GET['id'];
        $opcion = 'EDITAR';

        if ($recibo->Seleccionar()) {
            require_once("view/recibosmantenimiento.php");
        } else {
            $_SESSION["CRUDMVC_ERROR"] = $recibo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Modificar()
    {
        $recibo = new RecibosModelo();
        $recibo->recibo_id = $_GET['id'];
        $recibo->factura_id = $_POST['factura_id'];
        $recibo->fecha = $_POST['fecha'];
        $recibo->importe = $_POST['importe'];

        if (($recibo->Modificar() == 1) || ($recibo->GetError() == ''))
            header("location:" . URLSITE . '?c=recibos&m=recibos');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $recibo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Borrar()
    {
        $recibo = new RecibosModelo();
        $recibo->recibo_id = $_GET['id'];

        if ($recibo->Borrar() == 1)
            header("location:" . URLSITE . '?c=recibos&m=recibos');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $recibo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Imprimir()
    {
        require_once("fpdf/fpdf.php");

        $recibo = new RecibosModelo();
        $recibo->recibo_id = $_GET['id'];
        
        if ($recibo->Seleccionar()) {
            $factura = new FacturasModelo();
            $factura->id = $recibo->factura_id;
            
            if ($factura->Seleccionar()) {
                $pdf = new FPDF();
                $pdf->AddPage();
                $pdf->SetFont('Arial', 'B', 16);
                $pdf->Cell(0, 10, 'RECIBO DE PAGO', 0, 1, 'C');
                $pdf->Ln(10);
                
                $pdf->SetFont('Arial', '', 12);
                
                // Nombre del Cliente
                // FacturasModelo::Seleccionar uses a JOIN, so we can access cliente_nombre and cliente_apellidos from filas[0]
                $nombre_cliente = $factura->filas[0]->cliente_nombre . ' ' . $factura->filas[0]->cliente_apellidos;
                
                $pdf->Cell(50, 10, 'Nombre del Cliente:', 0, 0);
                $pdf->Cell(0, 10, utf8_decode($nombre_cliente), 0, 1);
                
                $pdf->Cell(50, 10, utf8_decode('Número de Factura:'), 0, 0);
                $pdf->Cell(0, 10, $factura->numero, 0, 1);
                
                $pdf->Cell(50, 10, 'Fecha de Factura:', 0, 0);
                $pdf->Cell(0, 10, $factura->fecha, 0, 1);
                
                $pdf->Cell(50, 10, 'Fecha del Recibo:', 0, 0);
                $pdf->Cell(0, 10, $recibo->fecha, 0, 1);
                
                $pdf->Cell(50, 10, 'Importe del Recibo:', 0, 0);
                $pdf->Cell(0, 10, number_format($recibo->importe, 2) . ' EUR', 0, 1);
                
                $pdf->Output();
            } else {
                echo "Error: No se encontró la factura con ID " . $recibo->factura_id;
            }
        } else {
            $_SESSION["CRUDMVC_ERROR"] = $recibo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }
}
?>
