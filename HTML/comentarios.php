<?php
// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start(); 
}
require_once("conexion.php");

// Detectar el ID del anime actual
$idAnimeActual = isset($_GET['id']) ? intval($_GET['id']) : 0;
?>

<link href="../css/estilos_comentarios.css" rel="stylesheet">

<div class="coments-container">
    <form action="" method="post">
        <fieldset class="comentarios">
            <legend>Deja tu opinión</legend>
            
            <textarea name="comentario" class="comentarios_s" placeholder="Escribe tu comentario aquí..." required></textarea>
            
            <label>Valoración:</label>
            <div class="estrellas"></div>
            
            <input class="regalo" type="hidden" name="estrellas" id="ratingValue" value="">
            
            <input class="enviar" type="submit" value="Enviar Comentario">
        </fieldset>
    </form> 
</div>

<script src="../JS/estrellas.js"></script>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['usuari'])) {
    
    $usuario = $_SESSION['usuari'];
    $comentario = isset($_POST['comentario']) ? mysqli_real_escape_string($conexion, $_POST['comentario']) : '';
    $valoracion = isset($_POST['estrellas']) ? intval($_POST['estrellas']) : 0;

    if ($comentario != "" && $idAnimeActual > 0 && $valoracion > 0) {
        
        $sqlInsert = "INSERT INTO animeresenas (IdAnime, Usuario, Comentario, Puntuacion, Fecha) 
                      VALUES ('$idAnimeActual', '$usuario', '$comentario', '$valoracion', NOW())";
        
        if ($conexion->query($sqlInsert) === TRUE) {
            
            
            $sqlPromedio = "SELECT AVG(Puntuacion) as media FROM animeresenas WHERE IdAnime = $idAnimeActual";
            $resultadoPromedio = $conexion->query($sqlPromedio);
            
            if ($filaPromedio = $resultadoPromedio->fetch_assoc()) {
                $nuevaMedia = $filaPromedio['media'];
                
                
                $sqlUpdateMedia = "UPDATE anime SET Media_Resenas = '$nuevaMedia' WHERE IdAnime = $idAnimeActual";
                
                if (!$conexion->query($sqlUpdateMedia)) {
                    echo "";
                }
            }
            

            echo "<script>window.location.href='anime.php?id=" . $idAnimeActual . "';</script>";
            
        } else {
            echo "<p style='color:red; text-align:center;'>Error al guardar: " . $conexion->error . "</p>";
        }
    } else {
        if ($valoracion == 0) {
            echo "<p style='color:orange; text-align:center;'>Por favor, selecciona una puntuación (estrellas).</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>Error: Datos incompletos.</p>";
        }
    }
}
?>

<?php
$sql = "SELECT Usuario, Puntuacion, Comentario, Fecha 
        FROM animeresenas 
        WHERE IdAnime = $idAnimeActual 
        ORDER BY Fecha DESC";

$resultado = $conexion->query($sql);

echo '<div class="lista-comentarios">';
echo '<h3>Comentarios de la comunidad</h3>';

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo '<div class="comentario">';
        echo '<p><strong>' . htmlspecialchars($fila['Usuario']) . '</strong> ';
        if(isset($fila['Fecha'])) {
            echo '<span class="fecha-comentario" style="float:right; font-size:0.8rem; color:#aaa;">' . date("d/m/Y", strtotime($fila['Fecha'])) . '</span>';
        }
        echo '</p>';
        
        echo '<p class="valoracion">';
        $puntos = intval($fila['Puntuacion']);
        if ($puntos > 0) {
            for($i=0; $i < $puntos; $i++) { echo '⭐'; }
        } else {
             echo '<span style="font-size:0.8rem; color:#666;">Sin puntuación</span>';
        }
        echo '</p>';
        
        echo '<p>' . nl2br(htmlspecialchars($fila['Comentario'])) . '</p>';
        echo '</div>';
    }
} else {
    echo '<p class="no-comentarios">Aún no hay comentarios. ¡Sé el primero en opinar!</p>';
}

echo '</div>';
?>