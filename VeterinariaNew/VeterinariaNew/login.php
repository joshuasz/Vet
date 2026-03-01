<?php
include 'Conexionbd.php';
session_start();
$message = array();

if(isset($_POST['bnt_registrarse'])){
    $filter_email = filter_var($_POST['email'], FILTER_SANITIZE_STRING);
    $email = mysqli_real_escape_string($condb, $filter_email);

    $filter_contraseña = filter_var($_POST['contraseña'], FILTER_SANITIZE_STRING);
    $contraseña = mysqli_real_escape_string($condb, $filter_contraseña);

    $select_user = mysqli_query($condb, "SELECT * FROM Usuarios WHERE email='$email' AND contrasena='$contraseña'") or die('query failed');
    
    if(mysqli_num_rows($select_user) > 0){
        $row = mysqli_fetch_assoc($select_user);
        if($row['tipo_usuario'] == 'admin'){
            $_SESSION['nombre_admin'] = $row['nombre'];
            $_SESSION['email_admin'] = $row['email'];
            $_SESSION['id_admin'] = $row['id'];
            header('location:admin.php');
            exit;
        } else if($row['tipo_usuario'] == 'usuario'){
            $_SESSION['nombre_usuario'] = $row['nombre'];
            $_SESSION['email_usuario'] = $row['email'];
            $_SESSION['id_usuario'] = $row['id'];
            header('location:index.php');
            exit;
        } else {
            $message[] = 'Correo o contraseña incorrectos.';
        }
    } else {
        $message[] = 'Correo o contraseña incorrectos.';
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
                    <span>'.$msg.'</span>
                    <i class="fa-regular fa-circle-xmark" onclick="this.parentElement.remove()"></i>
                </div>';   
            }
        }
        ?>
    <section class="form-container">
        <form action="" method="post">
            <h3>Inicie Sesión ahora.</h3>
           
            <input type="email" name="email" placeholder="Digite su email" required>
            <input type="password" name="contraseña" placeholder="Digite su contraseña" required>
            <input type="submit" name="bnt_registrarse" class="bnt" value="Iniciar Sesión">
            <p>¿No tiene una cuenta?<a href="Registrarse.php">Registrese</a></p>
        </form>
    </section> 
</body>
</html>