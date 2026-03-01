<?php
include 'Conexionbd.php';
session_start();
$id_admin = $_SESSION['id_admin'];
if (!isset($id_admin)) {
    header('location:login.php');
    exit;
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('location:login.php');
}
/************** Borrar detalles de ordenes de la bd *****************/
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    mysqli_query($condb, "DELETE FROM `ordenes` WHERE id = '$delete_id'") or die('query failed');
    header('location:admin_ordenes.php');
}

/************** actualizar detalles de ordenes de la bd *****************/
if (isset($_POST['update_order'])) {
    $order_id = $_POST['order_id'];
    $update_payment = $_POST['update_payment'];

    mysqli_query($condb, "UPDATE `ordenes` SET estadoPago='$update_payment' WHERE id='$order_id'") or die('query failed');
    $message[] = 'Estado de pago actualizado exitosamente';
}

?>

<!--HTML-->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="Conexionbd.php">
    <title>Panel Admin | Ordenes</title>
</head>

<body>
    <?php include 'admin_header.php'; ?>
    <?php
    if (isset($message)) {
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

    <section class="order-container">
        <h1 class="title">Pedidos Totales Realizados </h1>
        <div class="box-container">
            <?php
            $select_orders = mysqli_query($condb, "SELECT * FROM `ordenes`") or die('query failed');
            if (mysqli_num_rows($select_orders) > 0) {
                while ($fetch_orders = mysqli_fetch_assoc($select_orders)) {

            ?>
                    <div class="box">
                        <p>Nombre de usuario: <span> <?php echo $fetch_orders['nombre']; ?> </span></p>
                        <p>Id de usuario: <span> <?php echo $fetch_orders['id_usuario']; ?> </span></p>
                        <p>Fecha del pedido: <span> <?php echo $fetch_orders['fecha_pedido']; ?> </span></p>
                        <p>Número: <span> <?php echo $fetch_orders['numero']; ?> </span></p>
                        <p>Correo: <span> <?php echo strtolower($fetch_orders['email']); ?> </span></p>
                        <p>Precio Total: ₡<span> <?php echo $fetch_orders['totalPrecio']; ?>/-</span></p>
                        <p>método de pago: <span> <?php echo $fetch_orders['metodo']; ?> </span></p>
                        <p>dirreción: <span> <?php echo $fetch_orders['direccion']; ?> </span></p>
                        <p>total de productos: <span> <?php echo $fetch_orders['totalProductos']; ?> </span></p>
                        <form method="post">
                            <input type="hidden" name="order_id" value="<?php echo $fetch_orders['id']; ?>">
                            <select name="update_payment">
                                <option value="pendiente" <?php if ($fetch_orders['estadoPago'] == 'pendiente') echo 'selected'; ?>>Pendiente</option>
                                <option value="completada" <?php if ($fetch_orders['estadoPago'] == 'completada') echo 'selected'; ?>>Completada</option>
                            </select>
                            <input type="submit" name="update_order" value="actualizar orden" class="bnt">
                            <a href="admin_ordenes.php?delete=<?php echo $fetch_orders['id']; ?>" class="delete" onclick="return confirm('¿Borrar esto?')">Borrar</a>
                        </form>
                    </div>
            <?php
                }
            }

            ?>
        </div>
    </section>




</body>

</html>