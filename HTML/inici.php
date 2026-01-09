<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AnimeReviews - Inicio</title>
  <link rel="icon" href="../img/petitet.png" type="image/png">
  <link href="../css/estilos.css" rel="stylesheet">
</head>

<body>
  <?php
  require_once("header.php");
  require_once("conexion.php");
  ?>

  <main>
    <div class="content">
      
      <section class="section">
        <div style="display:flex; align-items:center; justify-content:space-between; ">
            <h2>Lo más nuevo</h2>
        </div>

        <div class="carrusel-container">
            <button class="btn-nav btn-prev" id="btnLeft">&#10094;</button>
            
            <div class="slider" id="sliderNovedades">
    <?php
    $sql = "
        SELECT * FROM (
            (SELECT IdAnime as id, Nombre as titulo, Media_Resenas as valoracion, 'anime' as tipo, Fecha_Lanzamiento as fecha FROM anime ORDER BY Fecha_Lanzamiento DESC LIMIT 4)
            UNION
            (SELECT IdPelicula as id, Nombre as titulo, Media_Resenas as valoracion, 'pelicula' as tipo, Fecha_Lanzamiento as fecha FROM peliculasanime ORDER BY Fecha_Lanzamiento DESC LIMIT 4)
            UNION
            (SELECT IdManga as id, Nombre as titulo, Media_Resenas as valoracion, 'manga' as tipo, Fecha_Lanzamiento as fecha FROM mangas ORDER BY Fecha_Lanzamiento DESC LIMIT 4)
        ) as combinados
        ORDER BY fecha DESC
    ";

    $resultado = mysqli_query($conexion, $sql);

    if ($resultado) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $titulo = $fila['titulo'];
            $id = $fila['id'];
            $tipo = $fila['tipo'];
            $valoracion = $fila['valoracion'] ? "⭐ " . $fila['valoracion'] . "/5" : "Sin valoración";
            $rutaImagen = "../img/" . $titulo . ".jpg";

            $paginaDestino = "";
            if ($tipo == 'anime') { $paginaDestino = "anime.php"; }
            elseif ($tipo == 'manga') { $paginaDestino = "manga.php"; }
            elseif ($tipo == 'pelicula') { $paginaDestino = "peli.php"; }

            echo "
            <a href='$paginaDestino?id=$id' class='card-enlace'>
                <div class='card'>
                    <img src='$rutaImagen' alt='$titulo' onerror=\"this.src='../img/petitet.png'\">
                    <h3>$titulo</h3>
                    <p style='font-weight: bold; color: #ffca28; margin-top: 5px;'>$valoracion</p>
                </div>
            </a>
            ";
        }
    }
    ?>
</div>
            
            <button class="btn-nav btn-next" id="btnRight">&#10095;</button>
        </div>
      </section>
    
      <section class="section">
        
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <h2>Mejor valorados</h2>
        </div>

        <div class="carrusel-container">
            <button class="btn-nav btn-prev" id="btnLeftVal">&#10094;</button>
            
            <div class="slider" id="sliderValorados">
                <?php
                // Agregamos 'id' a la selección
                $sqlTop = "
                    SELECT * FROM (
                        (SELECT IdAnime as id, Nombre as titulo, Media_Resenas as valoracion, 'anime' as tipo FROM anime ORDER BY Media_Resenas DESC LIMIT 5)
                        UNION
                        (SELECT IdPelicula as id, Nombre as titulo, Media_Resenas as valoracion, 'pelicula' as tipo FROM peliculasanime ORDER BY Media_Resenas DESC LIMIT 5)
                        UNION
                        (SELECT IdManga as id, Nombre as titulo, Media_Resenas as valoracion, 'manga' as tipo FROM mangas ORDER BY Media_Resenas DESC LIMIT 5)
                    ) as combinados
                    ORDER BY valoracion DESC
                ";

                $resTop = mysqli_query($conexion, $sqlTop);

                if ($resTop) {
                    while ($fila = mysqli_fetch_assoc($resTop)) {
                        $titulo = $fila['titulo'];
                        $id = $fila['id'];
                        $tipo = $fila['tipo'];
                        $valoracion = $fila['valoracion'] ? "⭐ " . $fila['valoracion'] . "/5" : "Sin valoración";
                        $rutaImagen = "../img/" . $titulo . ".jpg";

                        // Lógica de redirección
                        $paginaDestino = "";
                        if ($tipo == 'anime') { $paginaDestino = "anime.php"; }
                        elseif ($tipo == 'manga') { $paginaDestino = "manga.php"; }
                        elseif ($tipo == 'pelicula') { $paginaDestino = "peli.php"; }

                        echo "
                        <a href='$paginaDestino?id=$id' class='card-enlace'>
                            <div class='card'>
                                <img src='$rutaImagen' alt='$titulo' onerror=\"this.src='../img/petitet.png'\">
                                <h3>$titulo</h3>
                                <p style='font-weight: bold; color: #ffca28; margin-top: 5px;'>$valoracion</p>
                            </div>
                        </a>
                        ";
                    }
                }
                ?>
            </div>
            
            <button class="btn-nav btn-next" id="btnRightVal">&#10095;</button>
        </div>
      </section>

      <section class="section">
        <div style="display:flex; align-items:center; justify-content:space-between;">
            <h2>Aleatorios</h2>
        </div>

        <div class="carrusel-container">
            <button class="btn-nav btn-prev" id="btnLeftRand">&#10094;</button>
            
            <div class="slider" id="sliderAleatorios">
                <?php
                // Agregamos 'id' a la selección
                $sqlRand = "
                    SELECT * FROM (
                        (SELECT IdAnime as id, Nombre as titulo, Media_Resenas as valoracion, 'anime' as tipo FROM anime ORDER BY RAND() LIMIT 5)
                        UNION
                        (SELECT IdPelicula as id, Nombre as titulo, Media_Resenas as valoracion, 'pelicula' as tipo FROM peliculasanime ORDER BY RAND() LIMIT 5)
                        UNION
                        (SELECT IdManga as id, Nombre as titulo, Media_Resenas as valoracion, 'manga' as tipo FROM mangas ORDER BY RAND() LIMIT 5)
                    ) as aleatorios
                    ORDER BY RAND() 
                ";

                $resRand = mysqli_query($conexion, $sqlRand);

                if ($resRand) {
                    while ($fila = mysqli_fetch_assoc($resRand)) {
                        $titulo = $fila['titulo'];
                        $id = $fila['id'];
                        $tipo = $fila['tipo'];
                        $valoracion = $fila['valoracion'] ? "⭐ " . $fila['valoracion'] . "/5" : "Sin valoración";
                        $rutaImagen = "../img/" . $titulo . ".jpg";

                        $paginaDestino = "";
                        if ($tipo == 'anime') { $paginaDestino = "anime.php"; }
                        elseif ($tipo == 'manga') { $paginaDestino = "manga.php"; }
                        elseif ($tipo == 'pelicula') { $paginaDestino = "pelis.php"; }

                        echo "
                        <a href='$paginaDestino?id=$id' class='card-enlace'>
                            <div class='card'>
                                <img src='$rutaImagen' alt='$titulo' onerror=\"this.src='../img/petitet.png'\">
                                <h3>$titulo</h3>
                                <p style='font-weight: bold; color: #ffca28; margin-top: 5px;'>$valoracion</p>
                            </div>
                        </a>
                        ";
                    }
                }
                ?>
            </div>
            
            <button class="btn-nav btn-next" id="btnRightRand">&#10095;</button>
        </div>
      </section>
      
    </div>

    <aside>
      <h2 class="trailer_titulo">Trailers</h2>
      <div class="trailer"><iframe width="560" height="315" src="https://www.youtube-nocookie.com/embed/1iBnWJKbvHI?si=zQFZmW17kcU-oWar" frameborder="0" allowfullscreen></iframe></div>
      <div class="trailer"><iframe width="560" height="315" src="https://www.youtube-nocookie.com/embed/yfeCCnOPqrA?si=vDhgqR8k9nzCuoGI" frameborder="0" allowfullscreen></iframe></div>
      <div class="trailer"><iframe width="560" height="315" src="https://www.youtube.com/embed/n6HZo_33YaQ?si=mJ9h2MXEPUXmmAo_"frameborder="0" allowfullscreen></iframe></div>
      <div class="trailer"><<iframe width="560" height="315" src="https://www.youtube.com/embed/wPFeBxt7VXI?si=_uM7zj_aM8UozXPb" frameborder="0" allowfullscreen></iframe></div>  
      <div class="trailer"><<iframe width="560" height="315" src="https://www.youtube.com/embed/LjAgmxL5xkw?si=EK8ivbbpB4nki-Kf" frameborder="0" allowfullscreen></iframe></div>
      <div class="trailer"><<iframe width="560" height="315" src="https://www.youtube.com/embed/agUXXXYvAgM?si=YHHRM28Duv7qcoFk" frameborder="0" allowfullscreen></iframe></div>
      <div class="trailer"><<iframe width="560" height="315" src="https://www.youtube.com/embed/6NCsj0anAt8?si=fnRB7lqzZYYxe-cS" frameborder="0" allowfullscreen></iframe></div>
    </aside>
  </main>

  <script>
    //slider
    function activarSlider(sliderId, btnLeftId, btnRightId) {
        const slider = document.getElementById(sliderId);
        const btnLeft = document.getElementById(btnLeftId);
        const btnRight = document.getElementById(btnRightId);

        if (!slider || !btnLeft || !btnRight) return;

        //duplicar per ferho "infinit"
        const tarjetas = Array.from(slider.children);
        tarjetas.forEach(item => {
            let clone = item.cloneNode(true);
            slider.appendChild(clone);
        });


        let mitadAncho = 0;
        const actualizarMedidas = () => { mitadAncho = slider.scrollWidth / 2; };


        window.addEventListener('load', actualizarMedidas);
        window.addEventListener('resize', actualizarMedidas);

        //scroll infinit
        slider.addEventListener('scroll', () => {
            if (mitadAncho === 0) actualizarMedidas();
            if (slider.scrollLeft >= mitadAncho) {
                slider.scrollLeft -= mitadAncho;
            } else if (slider.scrollLeft <= 0) {
                slider.scrollLeft += mitadAncho;
            }
        });

        //botons
        btnRight.addEventListener('click', () => {
            slider.scrollBy({ left: 300, behavior: 'smooth' });
        });

        btnLeft.addEventListener('click', () => {
            
            if (slider.scrollLeft <= 50) slider.scrollLeft += mitadAncho;
            slider.scrollBy({ left: -300, behavior: 'smooth' });
        });

        //doble costat rodeta
        slider.addEventListener('wheel', (evt) => {
            evt.preventDefault();
            if (mitadAncho === 0) actualizarMedidas();

            
            if (evt.deltaY < 0 && slider.scrollLeft <= 0) slider.scrollLeft = mitadAncho;
            if (evt.deltaY > 0 && slider.scrollLeft >= mitadAncho) slider.scrollLeft = 0;

            slider.scrollLeft += evt.deltaY * 3; 
        });
    }
    activarSlider('sliderNovedades', 'btnLeft', 'btnRight');
    activarSlider('sliderValorados', 'btnLeftVal', 'btnRightVal');
    activarSlider('sliderAleatorios', 'btnLeftRand', 'btnRightRand');

</script>
</body>
</html>