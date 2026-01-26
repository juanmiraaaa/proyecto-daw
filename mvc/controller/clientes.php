<?php
if (session_status() === PHP_SESSION_NONE)
    session_start();

require_once("model/clientes.php");

class ClientesControlador
{
    static function index()
    {
        $clientes = new ClientesModelo();
        $clientes->Seleccionar();
        require_once("view/clientes.php");
    }

    function Nuevo()
    {
        $cliente = new ClientesModelo();
        $opcion = 'NUEVO';
        require_once("view/clientesmantenimiento.php");
    }

    function Insertar()
    {
        $cliente = new ClientesModelo();
        $cliente->nombre = $_POST['nombre'];
        $cliente->email = $_POST['email'];
        $cliente->apellidos = $_POST['apellidos'];
        $cliente->fecha_nacimiento = $_POST['fecha_nacimiento'];
        $cliente->contrasenya = $_POST['contrasenya'];

        // ENCRIPTACIÓN DE DIRECCIÓN
        $cliente->direccion = $_POST['direccion'];

        $cliente->cp = $_POST['cp'];
        $cliente->poblacion = $_POST['poblacion'];
        $cliente->provincia = $_POST['provincia'];
        $cliente->forma_pago = $_POST['forma_pago'];

        if ($cliente->Insertar() == 1)
            header("location:" . URLSITE . '?c=clientes');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $cliente->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Editar()
    {
        $cliente = new ClientesModelo();
        $cliente->id = $_GET['id'];
        $opcion = 'EDITAR';

        if ($cliente->Seleccionar()) {

            $cliente->direccion = $cliente->direccion;

            require_once("view/clientesmantenimiento.php");
        } else {
            $_SESSION["CRUDMVC_ERROR"] = $cliente->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Modificar()
    {
        $cliente = new ClientesModelo();
        $cliente->id = $_GET['id'];
        $cliente->nombre = $_POST['nombre'];
        $cliente->email = $_POST['email'];
        $cliente->apellidos = $_POST['apellidos'];
        $cliente->fecha_nacimiento = $_POST['fecha_nacimiento'];
        $cliente->contrasenya = $_POST['contrasenya'];

        // ENCRIPTACIÓN DE DIRECCIÓN
        $cliente->direccion = $_POST['direccion'];

        $cliente->cp = $_POST['cp'];
        $cliente->poblacion = $_POST['poblacion'];
        $cliente->provincia = $_POST['provincia'];
        $cliente->forma_pago = $_POST['forma_pago'];

        if (($cliente->Modificar() == 1) || ($cliente->GetError() == ''))
            header("location:" . URLSITE . '?c=clientes');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $cliente->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    function Borrar()
    {
        $cliente = new ClientesModelo();
        $cliente->id = $_GET['id'];

        if ($cliente->Borrar() == 1)
            header("location:" . URLSITE . '?c=clientes');
        else {
            $_SESSION["CRUDMVC_ERROR"] = $cliente->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    static function ExportarJson()
    {
        $clientes = new ClientesModelo();
        $clientes->Seleccionar();

        if ($clientes->filas) {

            foreach ($clientes->filas as $fila) {
                $fila->direccion = $fila->direccion;
            }
        }

        $json = json_encode($clientes->filas, JSON_PRETTY_PRINT);

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="clientes.json"');
        echo $json;
        exit;
    }

    static function ExportarCsv()
    {
        $clientes = new ClientesModelo();
        $clientes->Seleccionar();
        $rutaFichero = 'clientes.csv';

        try {
            $fichero = fopen($rutaFichero, "w");

            // Header
            fputs($fichero, "ID;Nombre;Apellidos;Email;Fecha Nacimiento;Direccion;CP;Poblacion;Provincia\n");

            foreach ($clientes->filas as $fila) {
                $cadena = "$fila->id;$fila->nombre;$fila->apellidos;$fila->email;$fila->fecha_nacimiento;$fila->direccion;$fila->cp;$fila->poblacion;$fila->provincia\n";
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