<?php
    include 'Conexionbd.php';
    session_start();

    $id_usuario = $_SESSION['id_usuario'];
    if (!isset($id_usuario)) {
        header('location:login.php');
    }

    /******** añadir productos a la lista de deseos ********/

    if (isset($_POST['add_to_wishlist'])) {
        $product_id = $_POST['product_id'];
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_POST['product_image'];

        $wishlist_number = mysqli_query($condb, "SELECT * FROM `wishlist` WHERE name = '$product_name' 
        AND user_id='$id_usuario' ") or die('query failed');
        $cart_number = mysqli_query($condb, "SELECT * FROM `cart` WHERE name = '$product_name' 
        AND user_id='$id_usuario' ") or die('query failed');

        if (mysqli_num_rows($wishlist_number) > 0) {
            $message[] = 'Producto ya está en favoritos';
        }  else {
            mysqli_query($condb, "INSERT INTO `wishlist`(`user_id`, `pid`, `name`, `price`, `image`) 
            VALUES ('$id_usuario', '$product_id', '$product_name', '$product_price', '$product_image')");
            $message[]='producto añadido a lista de deseos exitosamente';
        }
    }


  /******** Añadir productos al carrito ********/

if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];
    $product_quantity = 1; // Siempre establecer la cantidad en 1

    $cart_number = mysqli_query($condb, "SELECT * FROM `cart` WHERE name = '$product_name' AND user_id='$id_usuario' ") or die('query failed');

    if (mysqli_num_rows($cart_number) > 0) {
        $message[] = 'Producto ya está en favoritos';
    } else {
        mysqli_query($condb, "INSERT INTO `cart`(`user_id`, `pid`, `name`, `price`, `quantity`, `image`) 
        VALUES ('$id_usuario', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')");
        $message[] = 'Producto añadido al carrito exitosamente';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <?php include 'header.php' ?>

    <div class="shop">
        <h1 class="title"> Somos los mejores en calidad</h1>
        <?php
        if (isset($message)) {
            foreach ($message as $msg) {
                echo '
                <div class="message">
                    <span>' . $msg . ' </span>
                    <i class="fa-regular fa-circle-xmark" onclick="this.parentElement.remove()"></i>
                </div>
                ';
            }
        }
        ?>

<div class="box-container">
    <?php
    $select_products = mysqli_query($condb, "SELECT * FROM `products` WHERE tipoProducto = 'Animales'") or die('query failed');
    if (mysqli_num_rows($select_products) > 0) {
        while ($fetch_products = mysqli_fetch_assoc($select_products)) {
    ?>
            <form action="" method="post" class="box">
                <img src="images/<?php echo $fetch_products['image'] ?>">
                <div class="price">₡<?php echo $fetch_products['price'] ?>/-</div>
                <div class="name"><?php echo $fetch_products['name'] ?></div>
                <input type="hidden" name="product_id" value="<?php echo $fetch_products['id'] ?>">
                <input type="hidden" name="product_name" value="<?php echo $fetch_products['name'] ?>">
                <input type="hidden" name="product_price" value="<?php echo $fetch_products['price'] ?>">
                <input type="hidden" name="product_quantity" value="1" min="0">
                <input type="hidden" name="product_image" value="<?php echo $fetch_products['image'] ?>">
                <div class="icon">
                    <a href="view_page.php?pid=<?php echo $fetch_products['id']; ?>" class="fa-solid fa-eye"></a>
                    <button type="submit" name="add_to_wishlist" class="fa-solid fa-heart"></button>
                    <button type="submit" name="add_to_cart" class="fa-solid fa-cart-shopping"></button>
                </div>
            </form>
    <?php
        }
    } else {
        echo '<p class="subtitulo">No se han agregado productos aún</p>';
    }
    ?>
</div>

        
    </div>
    <?php include 'footer.php' ?>

    <script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
</body>

</html>
