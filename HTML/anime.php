<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Anime</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    

    <link href="../css/estilos_ficha.css" rel="stylesheet">
</head>
<body>

<?php
    require_once("header.php");
    require_once("conexion.php");


    if (isset($_GET['id'])) {
        $idAnime = intval($_GET['id']); 

       
        $sql = "SELECT * FROM anime WHERE IdAnime = $idAnime";
        $resultado = mysqli_query($conexion, $sql);

       
        if ($fila = mysqli_fetch_assoc($resultado)) {
        
            $nombre = $fila['Nombre'];
            $descripcion = $fila['Descripcion'];
            $autor = $fila['Autor'];
            $estudio = $fila['Estudio'];
            $fecha = $fila['Fecha_Lanzamiento'];
            $episodios = $fila['Num_Episodios'];
            $nota = $fila['Media_Resenas'];

            
            $rutaImagen = "../img/" . $nombre . ".jpg";
            

            $fechaFormateada = date("d/m/Y", strtotime($fecha));

            $notaTexto = $nota ? $nota . "/5" : "Sin valorar";
?>

    <main>
        <div class="ficha-container">
            
            <div class="ficha-imagen">
                <img src="<?php echo $rutaImagen; ?>" alt="<?php echo $nombre; ?>" onerror="this.src='../img/petitet.png'">
            </div>

            <div class="ficha-info">
                <h1 class="titulo-anime"><?php echo $nombre; ?></h1>

                <div class="datos-tecnicos">
                    <div class="dato-item"><strong>Autor:</strong> <?php echo $autor; ?></div>
                    <div class="dato-item"><strong>Estudio:</strong> <?php echo $estudio; ?></div>
                    <div class="dato-item"><strong>Estreno:</strong> <?php echo $fechaFormateada; ?></div>
                    <div class="dato-item"><strong>Episodios:</strong> <?php echo $episodios; ?> caps.</div>
                </div>

                <div class="descripcion">
                    <h3>Sinopsis</h3>
                    <p><?php echo nl2br($descripcion); ?></p>
                </div>

                <div class="valoracion-bloque">
                    <span>⭐ Puntuación: <?php echo $notaTexto; ?></span>
                </div>

                <br>
                <a href="inici.php" class="btn-volver">← Volver al inicio</a>
            </div>

        </div>
    </main>

<?php
        } else {
            echo "<div style='text-align:center; padding:50px;'><h2>Anime no encontrado.</h2><a href='inici.php' style='color:white;'>Volver</a></div>";
        }
    } else {
        echo "<div style='text-align:center; padding:50px;'><h2>No se ha seleccionado ningún anime.</h2><a href='inici.php' style='color:white;'>Volver</a></div>";
    }
?>
<?php
    require_once("comentarios.php");
    ?>
</body>
</html>