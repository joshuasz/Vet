<?php
include 'Conexionbd.php';
session_start();

$id_usuario = $_SESSION['id_usuario'];
if (!isset($id_usuario)) {
    header('location:login.php');
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    
</head>

<body>
    <?php include 'header.php' ?>
    <div class="banner2">
        <h1>Ordenes</h1>
        <p>Todas tus ordenes</p>
    </div>

    <div class="order-section">
        <div class="box-container">
            <?php
                $select_orders = mysqli_query($condb, "SELECT * FROM `ordenes` WHERE id_usuario='$id_usuario'") 
                or die('query failed');
                if(mysqli_num_rows($select_orders)>0) {
                    while ($fetch_orders=mysqli_fetch_assoc($select_orders)) {
            ?>
            <div class="box">
                <p>Fecha de pedido: <span><?php echo $fetch_orders['fecha_pedido'] ?></span></p>
                <p>Nombre de usuario: <span> <?php echo $fetch_orders['nombre']; ?> </span></p>
                <p>Número: <span> <?php echo $fetch_orders['numero']; ?> </span></p>
                <p>Correo: <span> <?php echo strtolower($fetch_orders['email']);?> </span></p>
                <p>dirreción: <span> <?php echo $fetch_orders['direccion']; ?> </span></p>
                <p>método de pago: <span> <?php echo $fetch_orders['metodo']; ?> </span></p>
                <p>Orden: <span> <?php echo $fetch_orders['totalProductos']; ?> </span></p>
                <p>Precio Total: ₡<span> <?php echo $fetch_orders['totalPrecio']; ?>/</span></p>
                <p>Estado de pago: <span> <?php echo $fetch_orders['estadoPago']; ?></span></p>
            </div>
            <?php
                    }
                } else {
                    echo '
                    <div class="empty"> 
                    <img> </img>
                    <p>no hay ordenes </p>
                    </div>
                ';
                }
            ?>
        </div>

    </div>

    <?php include 'footer.php' ?>

    <script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>

</body>
</html>