<?php
session_start();
require_once("conexion.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = $_POST['token'];
    $nueva_contra = $_POST['nueva_contra'];

    // Encriptamos la nueva contraseña
    $hash = password_hash($nueva_contra, PASSWORD_BCRYPT);

    // Actualizamos la contraseña y borramos el token para que no se pueda reusar
    $sql = "UPDATE usuarios SET contrasenya = ?, token = NULL, token_temporal = NULL WHERE token = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $hash, $token);
    
    if ($stmt->execute()) {
        $_SESSION['mensaje'] = "¡Contraseña cambiada con éxito! Ya puedes entrar.";
        header("Location: login.php");
    } else {
        echo "Error al cambiar la contraseña.";
    }
} else {
    header("Location: login.php");
}
?>