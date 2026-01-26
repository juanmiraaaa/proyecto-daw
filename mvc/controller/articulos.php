<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once("model/articulos.php");
class ArticulosControlador
{
    // Muestra el listado de todos los artículos
    static function index()
    {
        $articulos = new ArticulosModelo();
        $articulos->Seleccionar();
        require_once("view/articulos.php");
    }

    // Prepara la vista para un nuevo registro
    function Nuevo()
    {
        $opcion = 'NUEVO';
        require_once("view/articulosmantenimiento.php");
    }

    // Procesa la inserción de un nuevo artículo
    function Insertar()
    {
        $articulo = new ArticulosModelo();
        $articulo->referencia = $_POST['referencia'];
        $articulo->descripcion = $_POST['descripcion'];
        $articulo->precio = $_POST['precio'];
        $articulo->tipo_iva = $_POST['tipo_iva'];

        if ($articulo->Insertar() == 1) {
            header("location:" . URLSITE . '?c=articulos');
        } else {
            $_SESSION["CRUDMVC_ERROR"] = $articulo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    // Prepara la vista para la edición de un artículo existente
    function Editar()
    {
        $articulos = new ArticulosModelo();
        $articulos->id = $_GET['id'];
        $opcion = 'EDITAR';

        if ($articulos->Seleccionar()) {
            require_once("view/articulosmantenimiento.php");
        } else {
            $_SESSION["CRUDMVC_ERROR"] = $articulos->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    // Procesa la modificación de un artículo
    function Modificar()
    {
        $articulo = new ArticulosModelo();
        $articulo->id = $_GET['id'];
        $articulo->referencia = $_POST['referencia'];
        $articulo->descripcion = $_POST['descripcion'];
        $articulo->precio = $_POST['precio'];
        $articulo->tipo_iva = $_POST['tipo_iva'];

        // Se comprueba el éxito de la modificación o si no hubo cambios (GetError() == '')
        if (($articulo->Modificar() == 1) || ($articulo->GetError() == '')) {
            header("location:" . URLSITE . '?c=articulos');
        } else {
            $_SESSION["CRUDMVC_ERROR"] = $articulo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    // Procesa el borrado de un artículo
    function Borrar()
    {
        $articulo = new ArticulosModelo();
        $articulo->id = $_GET['id'];

        if ($articulo->Borrar() == 1) {
            header("location:" . URLSITE . '?c=articulos');
        } else {
            $_SESSION["CRUDMVC_ERROR"] = $articulo->GetError();
            header("location:" . URLSITE . "view/error.php");
        }
    }

    // Exporta el listado de artículos a formato JSON
    static function Exportar()
    {
        $articulos = new ArticulosModelo();
        $articulos->id = 0;
        $articulos->Seleccionar();

        $json = json_encode($articulos->filas, JSON_PRETTY_PRINT);

        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="articulos.json"');
        echo $json;
        exit;
    }
}
?>