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
    $product_quantity = 1; // Establecer la cantidad por defecto en 1

    $cart_number = mysqli_query($condb, "SELECT * FROM `cart` WHERE name = '$product_name' 
    AND user_id='$id_usuario' ") or die('query failed');

    if (mysqli_num_rows($cart_number) > 0) {
        $message[] = 'Producto ya está en el carrito';
    } else {
        mysqli_query($condb, "INSERT INTO `cart`(`user_id`, `pid`, `name`, `price`, `quantity`, `image`) 
        VALUES ('$id_usuario', '$product_id', '$product_name', '$product_price', '$product_quantity', '$product_image')");
        $message[] = 'Producto añadido al carrito exitosamente';
    }
}


/******** Eliminar productos a la lista de deseos ********/
if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    mysqli_query($condb, "DELETE FROM `wishlist` WHERE id = '$delete_id'") or die('query failed');
    header('location:wishlist.php') ;
}

/******** Eliminar productos a la lista de deseos ********/
if(isset($_GET['delete_all'])) {
    mysqli_query($condb, "DELETE FROM `wishlist` WHERE user_id = '$id_usuario'") or die('query failed');
    header('location:wishlist.php') ;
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
        <h1>Mi Lista de Deseos</h1>
        <p>Todo lo que desees</p>
    </div>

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
            $grand_total = 0;
            $select_wishlist = mysqli_query($condb, "SELECT * FROM `wishlist` WHERE user_id='$id_usuario'") 
            or die('query failed');
            if (mysqli_num_rows($select_wishlist) > 0) {
                while ($fetch_wishlist = mysqli_fetch_assoc($select_wishlist)) {
            ?>
                    <form action="" method="post" class="box">
                        <div class="icon">
                            <a href="wishlist.php?delete=<?php echo $fetch_wishlist['id'];?>" class="fa-regular fa-eye-slash"></a>
                            <a href="view_page.php?pid=<?php echo $fetch_wishlist['pid']; ?>" class="fa-solid fa-eye"></a>
                        </div>
                        <img src="images/<?php echo $fetch_wishlist['image'] ?>">
                        <div class="price">₡<?php echo $fetch_wishlist['price'] ?>/-</div>
                        <div class="name"><?php echo $fetch_wishlist['name'] ?></div>
                        <input type="hidden" name="product_id" value="<?php echo $fetch_wishlist['pid'] ?>">
                        <input type="hidden" name="product_name" value="<?php echo $fetch_wishlist['name'] ?>">
                        <input type="hidden" name="product_price" value="<?php echo $fetch_wishlist['price'] ?>">
                        <input type="hidden" name="product_image" value="<?php echo $fetch_wishlist['image'] ?>">
                        <button type="submit" name="add_to_cart" class="bnt">añadir al carrito<i class="fa-solid fa-cart-shopping"></i></button>
                        
                    </form>
            <?php
                $grand_total+= $fetch_wishlist['price'];
                }
            } else {
                echo '<div> 
                    <img> </img>
                    <p class="subtitulo">no hay productos en la lista de deseos </p>
                    </div>';
            }
            ?>
        </div>
        <div class="wishlist_total">
            <p>Total a pagar: <span>$<?php echo $grand_total?>/-</span></p>
            <a href="productos.php" class="bnt2"> Continuar comprando </a>
            <a href="wishlist.php?delete_all" class="bnt2 <?php echo ($grand_total > 1) ? '' : 'disabled'?>"
            onclick="return confirm('Estás seguro que quieres eliminar todo de la lista de deseos')">Eliminar Todo</a>
        </div>
    </div>
    <?php include 'footer.php' ?>

    <script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
</body>

</html>
