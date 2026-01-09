<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['usuario'])) {
    $user = $_SESSION['usuario'];


    $comentarios = isset($_POST['comentario']) ? $_POST['comentario'] : '';
    $valoracion = isset($_POST['estrellas']) ? intval($_POST['estrellas']) : 1;

    $errores=[];
    if (empty($comentario)) {
        $errores[]="El comentario no puede estar vacío.";
        exit();
    }
    if ($valoracion <= 0) {
        $errores[]= "La valoración debe ser mayor que 0.";
        exit();
    }
    if ($con->connect_error) {
        $errores[]= "Error de conexión: " . $con->connect_error;
        exit();
    }
   
}

?>