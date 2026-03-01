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
        } else if (mysqli_num_rows($cart_number) > 0) {
            $message[] = 'Producto ya está en el carrito';
        } else {
            mysqli_query($condb, "INSERT INTO `wishlist`(`user_id`, `pid`, `name`, `price`, `image`) 
            VALUES ('$id_usuario', '$product_id', '$product_name', '$product_price', '$product_image')");
            $message[]='producto añadido a favoritos exitosamente';
        }
    }


    /******** añadir productos al carrito ********/

    if (isset($_POST['add_to_cart'])) {
        $product_id = $_POST['product_id'];
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_POST['product_image'];
        $product_quantity = $_POST['product_quantity'];

        
        $cart_number = mysqli_query($condb, "SELECT * FROM `cart` WHERE name = '$product_name' 
        AND user_id='$id_usuario' ") or die('query failed');

        if (mysqli_num_rows($cart_number) > 0) {
            $message[] = 'Producto ya está en favoritos';
        } else {
            mysqli_query($condb, "INSERT INTO `cart`(`user_id`, `pid`, `name`, `price`, `quantity`, `image`) 
            VALUES ('$id_usuario', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')");
            $message[]='producto añadido al carrito exitosamente';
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
</head>

<body>
    <?php include 'header.php' ?>
    <div class="banner2">
        <h1>Detalle de los productos</h1>
        <p>Calidad de por vida</p>
    </div>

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
        <div class="view_page">
            <?php
                if (isset($_GET['pid'])) {
                    $pid = $_GET['pid'];
                    $select_products = mysqli_query($condb, "SELECT * FROM `products` WHERE id= '$pid'") 
                    or die('query failed');
                    if (mysqli_num_rows($select_products)>0) {
                        while ($fetch_products = mysqli_fetch_assoc($select_products)) {
                            # code...
                        
            ?>
                    <form action="" method="post" class="box">
                        <img src="images/<?php echo $fetch_products['image'] ?>">
                        <div class="detail">
                            <div class="price">₡<?php echo $fetch_products['price'] ?>/-</div>
                            <div class="name"><?php echo $fetch_products['name'] ?></div>
                            <div class="detail"><?php echo $fetch_products['product_detail'] ?></div>
                            <input type="hidden" name="product_id" value="<?php echo $fetch_products['id'] ?>">
                            <input type="hidden" name="product_name" value="<?php echo $fetch_products['name'] ?>">
                            <input type="hidden" name="product_price" value="<?php echo $fetch_products['price'] ?>">
                            <input type="hidden" name="product_image" value="<?php echo $fetch_products['image'] ?>">
                            <div class="icon">
                                <button type="submit" name="add_to_wishlist" class="fa-solid fa-heart"></button>
                                <input type="number" name="product_quantity" value="1" min="0" class="quantity">
                                <button type="submit" name="add_to_cart" class="fa-solid fa-cart-shopping"></button>
                        </div>
                        </div>
                    </form>
            <?php
                        }
                    }
                }
            ?>
        
    </div>
    <?php include 'footer.php' ?>

    
    <script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
</body>

</html>
