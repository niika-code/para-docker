<!DOCTYPE html>
<?php require_once("header.php"); ?>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    <link href="../css/login.css" rel="stylesheet"/> 
</head>
<body>
    <form action="recuperacion_contra.php" method="post" class="form"> 

        <div class="textocont">RECUPERAR CUENTA</div>
        
        <section class="total"> 
            <section class="datos"> 
                <fieldset class="medio">
                    <legend>RESTABLECER CONTRASEÑA</legend>
                    <div class="part1">
                        Introduce tu correo para recibir el enlace.
                        <div class="nombre">
                            <input class="escinp" id="correo" name="correo" type="email" placeholder="email@ejemplo.com" required> 
                            <span></span>
                        </div>
                    </div>
                </fieldset>
                <div class="botonenviar">
                   <button type="submit" class="Enviar">Enviar correo</button> 
                </div>
            </section>
        </section>
    </form>
</body>
</html>