<?php
// admin_header.php

if (!isset($_SESSION)) {
    session_start();
}

include 'Conexionbd.php';

$id_admin = $_SESSION['id_admin'];
if (!isset($id_admin)) {
    header('location:login.php');
    exit; 
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="style.css">
    <title>Document</title>
</head>
<body>
<header class="header">
    <div class="flex">
        <a href="admin.php" class="logo">Admin <span>Panel</span></a>
        <nav class="navbar">
            <a href="admin.php">Home</a>
            <a href="admin_productos.php">Productos</a>
            <a href="admin_ordenes.php">Ordenes</a>
            <a href="admin_usuarios.php">Usuarios</a>
        </nav>

        <div class="icons">
            <i class="fa-solid fa-bars" id="menu-btn"></i>
            <i class="fa-regular fa-user" id="user-btn"></i>
        </div>
  
        <div class="user-box">
            <p>username : <span><?php echo $_SESSION['nombre_admin']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['email_admin']; ?></span></p>
            <form method="post" class="logout">
                <button name="logout" class="logout-btn">LOG OUT</button>
            </form>
        </div>
    </div>
</header>
<script src="scripts.js"></script>
<script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
   
</body>
</html>





