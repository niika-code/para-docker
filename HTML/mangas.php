<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mangas</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    <link href="../css/estilos_animes.css" rel="stylesheet">
</head>
<?php
require_once("header.php");
require_once("conexion.php");
?>
<body>
<main>
        <h1 class="titulo-seccion">Todos los Mangas</h1>

        <div class="grid-catalogo">
            <?php
            // Consulta para obtener TODOS los animes
            $sql = "SELECT * FROM mangas ORDER BY Nombre ASC";
            $resultado = mysqli_query($conexion, $sql);

            if (mysqli_num_rows($resultado) > 0) {
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    $id = $fila['IdManga'];
                    $nombre = $fila['Nombre'];
                    $editorial = $fila['Editorial'];
                    $descripcion = $fila['Descripcion'];
                    $num_capitulos = $fila['Num_Cap'];
                    $nota = $fila['Media_Resenas'];
                    
                    // Imagen
                    $rutaImagen = "../img/" . $nombre . ".jpg";

                    // Formato Nota
                    $notaTexto = $nota ? "⭐ " . $nota . "/5" : "Sin valorar";

                    // Enlazamos a la ficha individual (anime.php) pasando el ID
                    echo "
                    <a href='manga.php?id=$id' class='card-catalogo'>
                        <div class='img-catalogo-container'>
                            <img src='$rutaImagen' alt='$nombre' onerror=\"this.src='../img/petitet.png'\">
                        </div>
                        
                        <div class='info-catalogo'>
                            <h3>$nombre</h3>
                            <p class='desc-corta'>$descripcion</p>
                            
                            <div class='meta-datos'>
                                <span>📺 $num_capitulos Tomos.</span>
                                <span style='color:#ffca28;'>$notaTexto</span>
                            </div>
                        </div>
                    </a>
                    ";
                }
            } else {
                echo "<p style='text-align:center; color:white; grid-column: 1 / -1;'>No hay animes disponibles.</p>";
            }
            ?>
        </div>
    </main>

</body>
</html>