<?php
include 'Conexionbd.php';
$message = array();

if(isset($_POST['bnt_registrarse'])){
    $filter_name = filter_var($_POST['nombre'], FILTER_SANITIZE_STRING);
    $nombre = mysqli_real_escape_string($condb, $filter_name);

    $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $email = mysqli_real_escape_string($condb, $filter_email);

    $filter_contraseña = filter_var($_POST['contraseña'], FILTER_SANITIZE_STRING);
    $contraseña = mysqli_real_escape_string($condb, $filter_contraseña);

    $filter_ccontraseña = filter_var($_POST['ccontraseña'], FILTER_SANITIZE_STRING);
    $ccontraseña = mysqli_real_escape_string($condb, $filter_ccontraseña);

    $select_user = mysqli_query($condb, "SELECT * FROM Usuarios WHERE email='$email'") or die('query failed');
    if(mysqli_num_rows($select_user) > 0){
        $message[] = 'El usuario ya existe o la contraseña no concuerda con la que digitó.';
    } else {
        if($contraseña != $ccontraseña){
            $message[] = 'La contraseña es diferente a la que puso.';
        } else {
            // Insertar datos en la tabla con el campo id autoincremental
            mysqli_query($condb, "INSERT INTO Usuarios (nombre, email, contrasena, tipo_usuario) VALUES ('$nombre', '$email', '$contraseña', 'usuario')") or die('query failed');

            $message[] = 'Registro exitoso';
            header('Location: login.php');
            exit;
        }
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Registro de usuarios</title>
</head>
<body>
<?php
        if(isset($message)){
            foreach ($message as $msg) {
                echo '
                <div class="message">
                    <span></span>
                    <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
                    ' . $msg . '
                </div>';   
            }
        }
        ?>
    <section class="form-container">
        <form action="" method="post">
            <h3>Regístrese ahora.</h3>
            <input type="text" name="nombre" placeholder="Digite su nombre" required>
            <input type="email" name="email" placeholder="Digite su email" required>
            <input type="password" name="contraseña" placeholder="Digite su contraseña" required>
            <input type="password" name="ccontraseña" placeholder="Digite otra vez su contraseña" required>
            <input type="submit" name="bnt_registrarse" class="bnt" value="Registrese ahora">
            <p>¿Ya tiene una cuenta?<a href="login.php">Inicie sesión.</a></p>
        </form>
    </section> 
</body>
</html>

