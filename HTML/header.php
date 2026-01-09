<?php 
session_start();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<header>
<link rel="stylesheet" href="../css/header.css">




    <div class="cabecera">
        <div>
            <a href="inici.php">
                <img class="logo" src="../img/petitet.png" alt="Logo"><h1 onclick="window.location.href='inici.php'">AnimeReviews</h1>
            </a>
            
        </div>
        

        <?php
        if (isset($_SESSION['usuari']) && isset($_SESSION['usuariID'])) {
            echo '<nav class="links">
                <a class="' . ($currentPage == 'animes.php' ? 'active' : '') . '" href="animes.php">Anime</a>
                <a class="' . ($currentPage == 'pelis.php' ? 'active' : '') . '" href="pelis.php">Películas</a>
                <a class="' . ($currentPage == 'mangas.php' ? 'active' : '') . '" href="mangas.php">Mangas</a>
                <a class="' . ($currentPage == 'quienes_somos.php' ? 'active' : '') . '" href="quienes_somos.php">Nosotros</a>
            </nav>';
        }
        ?>
        <div class=botones>
            
        <?php
            if (!isset($_SESSION['usuari']) && !isset($_SESSION['usuariID'])) {
                
        echo '<nav class="links">
         <a href="quienes_somos.php" class="btn ' . ($currentPage == 'quienes_somos.php' ? 'active' : '') . '">Nosotros</a>
        </nav>';
        
      
                if ($currentPage != 'login.php') {
                    echo '<a href="login.php">'; 
                    echo "<button class='crearPg'>Log in</button>";
                    echo '</a>';
                }

                if ($currentPage != 'registro.php') {
                    echo ' <a href="registro.php">';
                    echo "<button class='crearPg'>Sign up</button>";
                    echo '</a>';
                }
            }
            ?>
             <?php
            if(isset($_SESSION['usuari']) && isset($_SESSION['usuariID'])){
                echo "<div class='username'>";
                $usuari = $_SESSION['usuari'];
                echo ' <a href="#">';
                    echo "<button class='crearPg'>$usuari</button>";
                echo'</a>';
                
                echo "</div>";
                echo '<a href="logout.php">';
                echo "<button class='crearPg'>Log out</button>";
                echo '</a>';
            }
            ?>

        </div>
    
    </div>
</header>