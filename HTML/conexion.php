<?php
//conexion con el servidor
define('SERVIDOR', 'localhost');
define('USUARIO', 'root');
define('PASSWORD', '');
define('BASEDEDATOS', 'projectenika');

$conexion=new mysqli(SERVIDOR,USUARIO,PASSWORD,BASEDEDATOS);

if($conexion->connect_error) {
    
    die("Conexión fallida: " . $conexion->connect_error);
}
?>