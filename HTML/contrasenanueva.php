<!DOCTYPE html>
<?php 
require_once("header.php"); 
require_once("conexion.php");

// 1. Inicializamos la variable en falso por seguridad
$valido = false;
$mensaje_error = "";

// 2. Recogemos el token
$token = isset($_GET['token']) ? $_GET['token'] : '';

// 3. Comprobamos si el token es válido
if ($conexion) {
    // Consulta segura
    $sql = "SELECT id FROM usuarios WHERE token = ? AND token_temporal > NOW()";
    
    $stmt = $conexion->prepare($sql);
    
    if ($stmt) {
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $resultado = $stmt->get_result();
        
        if ($resultado) {
            $valido = $resultado->num_rows > 0;
        }
        $stmt->close();
    } else {
        // Esto nos dirá si falta la columna en la BBDD
        $mensaje_error = "Error SQL (posiblemente falten columnas en la BBDD): " . $conexion->error;
    }
} else {
    $mensaje_error = "Error de conexión a la base de datos.";
}
?>

<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Contraseña</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    <link href="../css/login.css" rel="stylesheet"/> 
</head>
<body>
    
    <?php if (!empty($mensaje_error)): ?>
        <div style="background: red; color: white; padding: 15px; text-align: center; margin: 20px;">
            <?php echo $mensaje_error; ?>
        </div>
    <?php endif; ?>

    <?php if ($valido): ?>
        <form action="guardar_contra.php" method="post" class="form"> 
            
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

            <div class="textocont">NUEVA CONTRASEÑA</div>
            <section class="total"> 
                <section class="datos"> 
                    <fieldset class="medio">
                        <legend>CAMBIAR CONTRASEÑA</legend>
                        <div class="part1">
                            
                            <div class="contrasenya">
                                <div class="cositas"><label>Nueva contraseña:</label></div>
                                <div class="inputmasojo">
                                    <input class="escinp contra98" type="password" name="nueva_contra" required minlength="6" placeholder="Mínimo 6 caracteres">
                                    <div class="imga">
                                        <img id="img-contrasenya" class="cerrado" src="../img/ojocerrado.png" onclick="cambio()"/>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </fieldset>
                    <div class="botonenviar">
                       <button type="submit" class="Enviar">Guardar Contraseña</button> 
                    </div>
                </section>
            </section>
        </form>
    <?php else: ?>
        <div class="form">
            <h2 style="color:white; text-align:center;">El enlace no es válido.</h2>
            <p style="color:#ddd; text-align:center;">Puede que haya caducado o sea incorrecto.</p>
            
            <?php if (empty($mensaje_error)): ?>
                <div class="botonenviar">
                    <a href="olvide.php" class="Enviar" style="text-decoration:none; display:block; text-align:center;">Volver a solicitar</a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <script src="../js/codigo.js"></script>
</body>
</html>