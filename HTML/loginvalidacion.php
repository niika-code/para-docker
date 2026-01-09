<?php 
require_once('conexion.php');
session_start(); 

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['usuari'])) {
    $usuari = $_POST['usuari']; 
    $contrasenya = $_POST['contrasenya']; 

    
    $sql = "SELECT * FROM usuarios WHERE usuari = '$usuari'";
    $resultado = mysqli_query($conexion, $sql);

    if ($resultado) {
        if (mysqli_num_rows($resultado) > 0) {
            $fila = $resultado->fetch_assoc();
            
            if(password_verify($contrasenya, $fila['contrasenya'])) {
                
                $_SESSION['usuari'] = $fila['usuari']; 
                
                
                $_SESSION['usuariID'] = $fila['id']; 
                
                
                header("Location: inici.php");
                exit();
                
            } else {
                $_SESSION['error'] = "Contraseña incorrecta";
                header('Location: login.php');
                exit();
            }
        } else {
            $_SESSION['error'] = "El usuario no existe";
            header('Location: login.php');
            exit();
        }
        mysqli_free_result($resultado);
    } else {
        echo "<div>Error de BDD: " . mysqli_error($conexion) . "</div>";
    }

    mysqli_close($conexion);
} 
?>