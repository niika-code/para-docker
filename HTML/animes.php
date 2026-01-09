<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Animes</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    
    <link href="../css/estilos_animes.css" rel="stylesheet">
</head>
<body>

<?php
    require_once("header.php");
    require_once("conexion.php");
?>

    <main>
        <h1 class="titulo-seccion">Todos los Animes</h1>

        <div class="grid-catalogo">
            <?php
            $sql = "SELECT * FROM anime ORDER BY Nombre ASC";
            $resultado = mysqli_query($conexion, $sql);

            if (mysqli_num_rows($resultado) > 0) {
                while ($fila = mysqli_fetch_assoc($resultado)) {
                    $id = $fila['IdAnime'];
                    $nombre = $fila['Nombre'];
                    $descripcion = $fila['Descripcion'];
                    $episodios = $fila['Num_Episodios'];
                    $nota = $fila['Media_Resenas'];
                    
                    $rutaImagen = "../img/" . $nombre . ".jpg";

                    $notaTexto = $nota ? "⭐ " . $nota . "/5" : "Sin valorar";
                    echo "
                    <a href='anime.php?id=$id' class='card-catalogo'>
                        <div class='img-catalogo-container'>
                            <img src='$rutaImagen' alt='$nombre' onerror=\"this.src='../img/petitet.png'\">
                        </div>
                        
                        <div class='info-catalogo'>
                            <h3>$nombre</h3>
                            <p class='desc-corta'>$descripcion</p>
                            
                            <div class='meta-datos'>
                                <span>📺 $episodios Caps.</span>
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