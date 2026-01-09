<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles de Peliculas</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    <link href="../css/estilos_ficha.css" rel="stylesheet">
</head>
<?php
    require_once("header.php");
    require_once("conexion.php"); 

       // 1. Verificar si recibimos un ID
       if (isset($_GET['id'])) {
        $idPeliculas = intval($_GET['id']); // Convertimos a entero por seguridad

        // 2. Consulta a la base de datos
        $sql = "SELECT * FROM peliculasanime WHERE IdPelicula = $idPeliculas";
        $resultado = mysqli_query($conexion, $sql);

        // 3. Comprobar si existe el anime
        if ($fila = mysqli_fetch_assoc($resultado)) {
            // Extraer variables para mantener el código HTML limpio
            $nombre = $fila['Nombre'];
            $descripcion = $fila['Descripcion'];
            $autor = $fila['Autor'];
            $estudio = $fila['Estudio'];
            $fecha = $fila['Fecha_Lanzamiento'];
            $duracion = $fila['Duracion_Minutos'];
            $nota = $fila['Media_Resenas'];

            // Lógica de Imagen (basada en el nombre, como pediste, sin campo 'Imagen' de la BD)
            // Si la imagen no carga, el onerror pondrá la de 'petitet.png'
            $rutaImagen = "../img/" . $nombre . ".jpg";
            
            // Formatear la fecha (opcional, para que se vea mas bonito: 03-10-2002)
            $fechaFormateada = date("d/m/Y", strtotime($fecha));

            // Formatear nota
            $notaTexto = $nota ? $nota . "/5" : "Sin valorar";
    ?>
<body>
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
                    <div class="dato-item"><strong>Minutos:</strong> <?php echo $duracion; ?> min.</div>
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
    require_once("comentaris_pelis.php");
    ?>
    </body>
</html>