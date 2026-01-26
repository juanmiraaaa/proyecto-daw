<?php
    
    if(session_status() === PHP_SESSION_NONE)
        session_start();
    class AppControlador
    {

        public static function index()
        {
            require_once("view/app.php");
        }

    }
?>