<?php



// Comprobamos si existe el archivo de conexión antes de cargarlo
if (file_exists("conexion.php")) {
    require_once("conexion.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiénes Somos | AnimeReviews</title>
    <link rel="icon" href="../img/petitet.png" type="image/png">
    
    <link href="../css/nosotros.css" rel="stylesheet">
</head>

<body>
    
    <?php
    // 3. CARGAR EL HEADER DE FORMA SEGURA
    if (file_exists("header.php")) {
        require_once("header.php");
    } else {
        // Fallback por si no encuentra el header, para que no se rompa la página
        echo "<div style='background:red; color:white; padding:10px; text-align:center;'>Error: No se encuentra header.php</div>";
        echo '<a href="inici.php" style="display:block; text-align:center; padding:10px;">Volver al inicio</a>';
    }
    ?>

    <main>
        
        <div class="content">

            <section class="section">
                <h2>Nuestra Misión</h2>
                <div class="mission-text">
                    <p>
                        No somos solo otra base de datos. Somos el punto de encuentro definitivo para los verdaderos amantes de la animación japonesa. 
                        Nacimos con una misión clara: <strong>elevar el estándar de la crítica de anime y manga</strong>.
                    </p>
                    <p>
                        Aquí analizamos, valoramos y exploramos las historias que marcan generaciones, separando las obras maestras del relleno, 
                        para que tú solo dediques tu tiempo a lo que realmente importa. Queremos crear una comunidad donde tu opinión cuenta tanto como la de los expertos.
                    </p>
                </div>
            </section>

            <section class="section">
                <h2>Mentes Maestras</h2>
                
                <div class="grid">
                    
                    <div class="team-card">
                        <img src="../img/voli.jpg" alt="Pol Rius" onerror="this.src='../img/petitet.png'">
                        
                        <div class="team-info">
                            <h3>Andreu Ensesa</h3>
                            <div class="member-role">Cofundador & Estrategia</div>
                            <p class="member-bio">
                                Analista de narrativas con una ambición imparable. Andreu deconstruye cada historia buscando la excelencia. Determinado a convertir esta plataforma en el referente mundial.
                            </p>
                        </div>
                    </div>

                    <div class="team-card">
                        <img src="../img/teemo.jpg" alt="Andreu Ensesa" onerror="this.src='../img/petitet.png'">
                        
                        <div class="team-info">
                            <h3>Pol Rius</h3>
                            <div class="member-role">Dirección Creativa</div>
                            <p class="member-bio">
                                La energía creativa de la web. Joven y con hambre de éxito.
                            </p>
                        </div>
                    </div>

                </div>
            </section>
        </div>

        <aside>
            <h2 class="trailer_titulo">Top Favoritos Staff</h2>
            
            <div class="card">
                <img src="../img/pol_fav.jpg" alt="Evangelion" onerror="this.src='../img/petitet.png'">
                <h3>Gengar</h3>
                <p style="font-size:0.9em; color:#666;">Fav. de Pol</p>
            </div>

            <div class="card">
                <img src="../img/kirito.jpg" alt="One Piece" onerror="this.src='../img/petitet.png'">
                <h3>Sword Art Online</h3>
                <p style="font-size:0.9em; color:#666;">Fav. de Andreu</p>
            </div>
        </aside>

    </main>

</body>
</html>