<!DOCTYPE html>
<?php
require_once("header.php");
?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio sesion</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    <link href="../css/login.css" rel="stylesheet"/>
</head>

<body>
    
    <form action="loginvalidacion.php" method="post" class="form">

        <div class="textocont">
            INICIA SESIÓN
        </div>
        <section class="total">
            
            <section class="datos">
            <fieldset class="medio"><legend>DATOS PERSONALES</legend>
                
                <div class="part1">
                    <div class="nombre">
                        <div class="cositas"><label for="nombre">Usuario:</label></div>
                        <input class="escinp" id="nombre" name="usuari" placeholder="Nombre de usuario" required spellcheck="false">
                        <span></span>
                    </div>
                
                    <div class="contrasenya contrasenya2">
                        <div class="cositas"><label for="apellidos">Contraseña:</label></div>
                        
                        <div class="inputmasojo">
                            <input class="escinp contra98" type="password" placeholder="Escribe tu contraseña" name="contrasenya" required spellcheck="false"/>
                            <div class="imga"><img id="img-contrasenya" class="cerrado" src="../img/ojocerrado.png" onclick="cambio()"/></div>
                        </div>
                    </div>
                    
                    <a class="recu" href="olvide.php">Recuperar contraseña</a>
                    
                </div>
            </fieldset>
            
            <div class="botonenviar">
                <button class="Enviar"> Enviar</button>
            </div>
                
        </section>
        <?php 
        // Si hay mensajes de éxito (ej: contraseña cambiada), los mostramos también
        if (isset($_SESSION['mensaje'])) {
            echo '<div style="background:green; color:white; padding:10px; margin-top:10px; text-align:center;">' . $_SESSION['mensaje'] . '</div>';
            unset($_SESSION['mensaje']); // Borrar mensaje tras mostrarlo
        }
        
        if (isset($_SESSION['error'])) {
            echo '<div class="alerta">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>
    </form>
    
<script src="../js/codigo.js"></script>
</body>
</html>