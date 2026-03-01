<?php
// header.php
include 'Conexionbd.php';

$id_usuario = $_SESSION['id_usuario'];
if (!isset($id_usuario)) {
    header('location: login.php');
}

if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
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
        <a href="index.php" class="logo">PET<span>WELL</span></a>
        <nav class="navbar">
            <a href="index.php">Home</a>
            <a href="productos.php">Productos</a>
            <a href="alimentos.php">Alimentos</a>
            <a href="animales.php">Animales</a>
            <a href="medicamentos.php">Medicamentos</a>
            <a href="order.php">Ordenes</a>
        </nav>
        <div class="icons">
            <i class="fa-solid fa-circle-user" id="user-btn"></i>
            <i class="fa-solid fa-bars" id="menu-btn"></i>
            <?php
                $select_wishlist = mysqli_query($condb, "SELECT * FROM `wishlist` WHERE user_id ='$id_usuario'")
                or die('query failed');
                $wishlist_num_rows = mysqli_num_rows($select_wishlist);
            ?>
            <a href="wishlist.php"><i class="fa-solid fa-heart"></i><span>(<?php echo $wishlist_num_rows;?>)</span></a>
            <?php
                $select_cart = mysqli_query($condb, "SELECT * FROM `cart` WHERE user_id ='$id_usuario'")
                or die('query failed');
                $cart_num_rows = mysqli_num_rows($select_cart);
            ?>
            <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i><span>(<?php echo $cart_num_rows;?>)</span></a>
            <i class="fa-solid fa-bars" id="menu-btn"></i>
        </div>
  
        <div class="user-box">
            <p>username : <span><?php echo $_SESSION['nombre_usuario']; ?></span></p>
            <p>email : <span><?php echo $_SESSION['email_usuario']; ?></span></p>
            <form method="post" class="logout">
                <button name="logout" class="logout-btn">LOG OUT</button>
            </form>
        </div>
    </div>
</header>
</body>

<script src="script.js"></script>
<script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
</html> 