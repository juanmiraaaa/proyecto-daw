<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once("config.php");
require_once("controller/app.php");
require_once("controller/articulos.php");
require_once("controller/clientes.php");
require_once("controller/facturas.php"); 
require_once("controller/recibos.php"); 


$controlador = '';

if (isset($_GET['c'])):
    $controlador = $_GET['c'];
    $metodo = $_GET['m'] ?? '';

    switch ($controlador):
        case 'clientes':
            $ctrl = new ClientesControlador();
            if ($metodo && method_exists($ctrl, $metodo)):
                $ctrl->{$metodo}();
            else:
                $ctrl->index();
            endif;
            break;

        case 'facturas':
            $ctrl = new FacturasControlador();
            if ($metodo && method_exists($ctrl, $metodo)):
                $ctrl->{$metodo}();
            else:
                $ctrl->index();
            endif;
            break;

        case 'articulos':
            $ctrl = new ArticulosControlador();
            if ($metodo && method_exists($ctrl, $metodo)):
                $ctrl->{$metodo}();
            else:
                $ctrl->index();
            endif;
            break;

        case 'lineas_factura':
            require_once("controller/lineas_factura.php");
            $ctrl = new LineasFacturaControlador();
            if ($metodo && method_exists($ctrl, $metodo)):
                $ctrl->{$metodo}();
            else:
                $ctrl->listar();
            endif;
            break;

        case 'recibos':
            $ctrl = new RecibosControlador();
            if ($metodo && method_exists($ctrl, $metodo)):
                $ctrl->{$metodo}();
            else:
                $ctrl->recibos();
            endif;
            break;



        default:
            $ctrl = new AppControlador();
            $ctrl->index();
    endswitch;

    

else:
    $ctrl = new AppControlador();
    $ctrl->index();
endif;
?>