<?php
include 'Conexionbd.php';
session_start();

$id_usuario = $_SESSION['id_usuario'];
if (!isset($id_usuario)) {
    header('location:login.php');
}

/************* Orden ***************/
if (isset($_POST['order_btn'])) {
    $name = mysqli_real_escape_string($condb, $_POST['nombre']);
    $email = mysqli_real_escape_string($condb, $_POST['email']);
    $number = mysqli_real_escape_string($condb, $_POST['number']);
    $method = mysqli_real_escape_string($condb, $_POST['method']);
    $address = mysqli_real_escape_string($condb, $_POST['city'] . $_POST['street'] . $_POST['flate'] . $_POST['pin']);
    $placed_on = date('d-m-Y');
    $cart_total = 0;
    $cart_products = array();
    $cart_query = mysqli_query($condb, "SELECT * FROM `cart` WHERE user_id='$id_usuario'") or die('query failed');

    if (mysqli_num_rows($cart_query) > 0) {
        while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $cart_products[] = $cart_item['name'] . ' (' . $cart_item['quantity'] . ')';
            $sub_total = ($cart_item['price'] * $cart_item['quantity']);
            $cart_total += $sub_total;
        }
    }

    $total_products = implode(', ', $cart_products);
    $estadoPago = 'pendiente'; // poner el estado de la orden

    mysqli_query($condb, "INSERT INTO `ordenes` (`id_usuario`, `nombre`, `numero`, `email`, `metodo`, `direccion`, `totalProductos`, `totalPrecio`, `fecha_pedido`, `estadoPago`) VALUES ('$id_usuario', '$name', '$number', '$email', '$method', '$address', '$total_products', '$cart_total', '$placed_on', '$estadoPago')");

    mysqli_query($condb, "DELETE FROM `cart` WHERE user_id='$id_usuario'");

    $message[] = 'orden completada exitosamente';
    header('location:order.php');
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
        <h1>Caja</h1>
        <p>Realizar pago</p>
    </div>
    <div class="checkout-form">
        <h1 class="title">Proceso de pago</h1>
        <?php
        if (isset($message)) {
            foreach ($message as $msg) {
                echo '
                <div class="message">
                    <span>' . $msg . '</span>
                    <i class="fa-regular fa-circle-xmark" onclick="this.parentElement.remove()"></i>
                </div>';
            }
        }
        ?>
        <div class="display-order">
            <?php
            $select_cart = mysqli_query($condb, "SELECT * FROM `cart` WHERE user_id='$id_usuario'")
                or die('query failed');
            $grand_total = 0;
            if (mysqli_num_rows($select_cart) > 0) {
                while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                    $total_price = ($fetch_cart['price'] * $fetch_cart['quantity']);
                    $grand_total += $total_price;
            ?>
                    <span><?= $fetch_cart['name']; ?>(<?= $fetch_cart['quantity']; ?>)</span>
            <?php
                }
            };
            ?>
            <span class="grand-total">Total a pagar: ₡<?= $grand_total; ?>/-</span>
        </div>
        <form method="post">
            <div class="input-field">
                <label>Nombre</label>
                <input type="text" name="nombre" placeholder="Nombre">
            </div>
            <div class="input-field">
                <label>Teléfono</label>
                <input type="number" name="number" placeholder="Teléfono" maxlength="8">
            </div>

            <div class="input-field">
                <label>Correo</label>
                <input type="email" name="email" placeholder="Correo">
            </div>
            <div class="input-field">
                <label>Seleccionar el tipo de pago:</label>
                <select name="method">
                    <option selected value="Efectivo en el lugar">Efectivo en el lugar</option>
                    <option value="Tarjeta">Tarjeta</option>
                    <option value="paypal">Paypal</option>
                    <option value="paytm">Apple Pay</option>
                </select>
            </div>
            <div class="input-field">
                <label>Provincia</label>
                <input type="text" name="city" placeholder="Ej: heredia">
            </div>
            <div class="input-field">
                <label>Cantón</label>
                <input type="text" name="street" placeholder="Nombre cantón">
            </div>
            <div class="input-field">
                <label>Dirección</label>
                <input type="text" name="flate" placeholder="Ej: dirección">
            </div>
            <div class="input-field">
                <label>Código Postal</label>
                <input type="number" name="number" placeholder="123456">
            </div>
            <input type="submit" name="order_btn" class="bnt" value="Pedir Ya">
        </form>
    </div>
    <?php include 'footer.php' ?>


    <script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
    <script>
        const precioInput = document.querySelector('input[name="number"]');
        precioInput.addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '').substring(0, 8);
        });
    </script>

</body>

</html>