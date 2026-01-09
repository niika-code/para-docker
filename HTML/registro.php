<?php
include 'conexion.php';

$usuario = "";
$email = "";
$errores = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    if (!isset($_POST['usuario']) || strlen(trim($_POST['usuario'])) < 3) {
        $errores[] = "El nombre de usuario debe tener al menos 3 caracteres.";
    } else {
        $usuario = trim($_POST['usuario']); 
    }

    if (!isset($_POST['email']) || !filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no tiene un formato correcto.";
    } else {
        $email = trim($_POST['email']);
    }

    if (!isset($_POST['contra']) || empty($_POST['contra'])) {
        $errores[] = "La contraseña es obligatoria.";
    } else {
        $password = $_POST['contra'];

        if (strlen($password) < 6) {
            $errores[] = "La contraseña debe tener como mínimo 6 caracteres.";
        }
        if (strlen($password) > 12) {
            $errores[] = "La contraseña no debe superar los 12 caracteres.";
        }
        if (!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
            $errores[] = "La contraseña debe contener al menos una letra mayúscula y un número.";
        }
    }

    $opciones_sexo = ["M", "F", "X"]; 
    $sexo = isset($_POST['sexo']) ? $_POST['sexo'] : "";

    if (!in_array($sexo, $opciones_sexo)) {
        $errores[] = "Debes seleccionar una opción de sexo válida.";
    }

    if (!isset($_POST['terminos'])) {
        $errores[] = "Debes aceptar los términos y condiciones.";
    }

    if (empty($errores)) {
        
        $stmt_check = $conexion->prepare("SELECT id FROM usuarios WHERE usuari = ? OR email = ?");
        $stmt_check->bind_param("ss", $usuario, $email);
        $stmt_check->execute();
        $stmt_check->store_result();

        if ($stmt_check->num_rows > 0) {
            $errores[] = "El usuario o el correo ya están siendo utilizados.";
        }
        $stmt_check->close();

        if (empty($errores)) {
            $contrasena_hash = password_hash($password, PASSWORD_BCRYPT);
            $tipo = 0;

            /*evitar inyecion SQL*/
            $stmt_insert = $conexion->prepare("INSERT INTO usuarios (usuari, email, contrasenya, sexe, tipo) VALUES (?, ?, ?, ?, ?)");
            $stmt_insert->bind_param("ssssi", $usuario, $email, $contrasena_hash, $sexo, $tipo);

            if ($stmt_insert->execute()) {
                
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                
                $_SESSION['usuario'] = $usuario;
                
                header("Location: inici.php");
                exit();

            } else {
                $errores[] = "Error al registrar en la base de datos: " . $stmt_insert->error;
            }
            $stmt_insert->close();
        }
    }
    
    $conexion->close();
}
?>
<?php
require_once("header.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width-device-width, initial-scale=1.0">
    <title>Registro</title>
    <link href="../css/registro.css" rel="stylesheet"/>
    <style>
        .errores-container {
            width: 80%;
            margin: 10px auto;
            padding: 10px;
            background-color: #ffdddd;
            border-left: 6px solid #f44336;
            color: #a94442;
        }
        .terminos-container {
            width: 100%;
            text-align: center;
            margin: 20px 0;
            color: white;
        }
        .terminos-container a {
            color: inherit;
            text-decoration: underline;
        }
    </style>
</head>
<body class="chulo"> 

<?php if (!empty($errores)): ?>
    <div class="errores-container">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="registro.php" method="post" class="form">

    <div class="textocont">
        REGÍSTRATE
    </div>
    
    <section class="total">
        
        <section class="datos">
            <fieldset class="medio"><legend>DATOS PERSONALES</legend>
                
                <div class="part1">
                    <div class="nombre">
                        <div class="cositas"><label for="nombre">Usuario:</label></div>
                        <input class="escinp escinp2" id="nombre" name="usuario" value="<?php echo htmlspecialchars($usuario); ?>" placeholder="Nombre de usuario" required spellcheck="false">
                        <span></span>
                    </div>
                
                    <div class="contrasenya">
                        <div class="cositas"><label for="apellidos">Contraseña:</label></div>
                        <div class="inputmasojo">
                            <input class="escinp pequeñito contra98" type="password" placeholder="Escribe tu contraseña" name="contra" required spellcheck="false" />
                            <div class="imga"><img id="img-contrasenya" class="cerrado" src="../img/ojocerrado.png" onclick="cambio()"/></div>
                        </div>
                        <span></span>
                    </div>
                
                    <div class="gmail">
                        <div class="cositas"><label for="edad">E-mail: </label></div>
                        <input class="escinp" id="edad" name="email" type="email" value="<?php echo htmlspecialchars($email); ?>" placeholder="Escribe tu E-mail">
                        <span></span>
                    </div>
                </div>
            </fieldset>
        </section>

        <section class="sexo">
            Sexo:
            <div class="sexobonito">
                <div> <input id="Hombre" type="radio" name="sexo" value="M"> <label for="bolita4">Hombre</label> </div>
                <div> <input id="Mujer" type="radio" name="sexo" value="F"> <label for="bolita5">Mujer</label> </div>
                <div> <input id="Otro" type="radio" name="sexo" value="X"> <label for="bolita6">Otro</label> </div>
            </div>
        </section>
        
    </section>

    <div class="terminos-container">
        <input id="terminos" type="checkbox" name="terminos" value="terminos" required/>
        <label for="terminos">
            He leído y acepto los 
            <a href="terminos.php" target="_blank">Términos</a> 
            y la 
            <a href="politica_privacidad.php" target="_blank">Política de Privacidad</a>
        </label>
    </div>

    <div class="botonenviar">
        <button class="Enviar"> Enviar</button>
    </div>
</form>

<script src="../js/codigo.js"></script>
</body>
</html>