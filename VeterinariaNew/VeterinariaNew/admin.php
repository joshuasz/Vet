<?php
include 'Conexionbd.php';
session_start();
$id_admin = $_SESSION['id_admin'];
if (!isset($id_admin)) {
    header('location:login.php');
    exit; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Pagina de admin</title>
</head>
<body>
<?php include 'admin_header.php'; ?>
<section class="dashboard"></section>
<h1 class="title">Dashboard</h1>
    <div class="box-container">
    <div class="box">
    <?php
        $total_pendiente = 0;
        $select_pendiente = mysqli_query($condb, "SELECT * FROM `ordenes` WHERE estadoPago = 'pendiente'")
        or die('Fallo el query');
        while ($fecth_pendiente = mysqli_fetch_assoc($select_pendiente)) {
        $total_pendiente += $fecth_pendiente['totalPrecio'];
    }
    ?>
    <h3>₡ <?php echo $total_pendiente; ?></h3>
    <p>Ordenes pendientes</p>
    </div>

    <div class="box">
    <?php
        $total_completa = 0;
        $select_completa = mysqli_query($condb, "SELECT * FROM `ordenes` WHERE estadoPago = 'completada'")
        or die('Fallo el query');
        while ($fecth_completa = mysqli_fetch_assoc($select_completa)) {
        $total_completa += $fecth_completa['totalPrecio'];
    }
    ?>
    <h3>₡ <?php echo $total_completa; ?></h3>
    <p>Ordenes completas</p>
    </div>

    <div class="box">
    <?php
        $select_ordenes = mysqli_query($condb, "SELECT * FROM `ordenes`") or die('Fallo el query');
        $numero_ordenes = mysqli_num_rows($select_ordenes);
    ?>
    <h3> <?php echo $numero_ordenes; ?></h3>
    <p>Ordenes realizadas</p>
    </div>

    <div class="box">
    <?php
        $select_productos = mysqli_query($condb, "SELECT * FROM `products`") or die('query failed');
        $numero_productos = mysqli_num_rows($select_productos);
    ?>
    <h3><?php echo $numero_productos; ?></h3>
    <p>Productos totales</p>
    </div>

    <div class="box">
    <?php
        $select_usuarios = mysqli_query($condb, "SELECT * FROM `Usuarios` WHERE tipo_usuario = 'usuario' ") or die('Fallo el query');
        $numero_usuarios = mysqli_num_rows($select_usuarios);
    ?>
    <h3> <?php echo $numero_usuarios; ?></h3>
    <p>Usuarios totales</p>
    </div>



</div>





</body>
</html>
