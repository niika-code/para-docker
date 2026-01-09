<?php
define('SERVIDOR', 'localhost');
define('USUARIO', 'root');
define('PASSWORD', '');
define('BASEDEDATOS', 'projectenika')

$con = new mysqli(SERVIDOR,USUARIO,PASSWORD,BASEDEDATOS);
if ($con->connect_error) {
    die("Conexion fallida: " . $con->connect_error);
}
?>