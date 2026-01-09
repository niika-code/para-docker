<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mangas</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    <link href="../css/estilos_ficha.css" rel="stylesheet">
</head>
<?php
    require_once("header.php");
    require_once("conexion.php"); 

       // 1. Verificar si ens dona la ID
       if (isset($_GET['id'])) {
        $IdManga = intval($_GET['id']); // Convertim a senser per seguretat

        // 2. Consulta a la base de datos
        $sql = "SELECT * FROM mangas WHERE IdManga = $IdManga";
        $resultado = mysqli_query($conexion, $sql);

        // 3. Comproba si existeix el manga
        if ($fila = mysqli_fetch_assoc($resultado)) {
            // Treiem valiables per netejar el html
            $nombre = $fila['Nombre'];
            $descripcion = $fila['Descripcion'];
            $autor = $fila['Autor'];
            $editorial = $fila['Editorial'];
            $fecha = $fila['Fecha_Lanzamiento'];
            $num_capitulos = $fila['Num_Cap'];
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
                    <div class="dato-item"><strong>Editorial:</strong> <?php echo $editorial; ?></div>
                    <div class="dato-item"><strong>Estreno:</strong> <?php echo $fechaFormateada; ?></div>
                    <div class="dato-item"><strong>Tomos:</strong> <?php echo $num_capitulos; ?></div>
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
    require_once("comentarios_manga.php");
    ?>
    </body>
</html>