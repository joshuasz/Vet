<?php
include 'Conexionbd.php';
session_start();

$id_usuario = $_SESSION['id_usuario'];
if (!isset($id_usuario)) {
    header('location:login.php');
}

/******** Actualizar productos del carrito ********/

if (isset($_POST['update_quantity_btn'])) {
    $update_quantity_id = $_POST['update_quantity_id'];
    $update_value = $_POST['update_quantity'];

    $update_query = mysqli_query($condb, "UPDATE `cart` SET `quantity`='$update_value' WHERE `id`='$update_quantity_id'") or die('query failed');
    if ($update_query) {
        header('location:cart.php');
    }
}


/******** añadir productos al carrito ********/
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];

    $cart_number = mysqli_query($condb, "SELECT * FROM `cart` WHERE name = '$product_name' 
    AND user_id='$id_usuario' ") or die('query failed');

    if (mysqli_num_rows($cart_number) > 0) {
        $message[] = 'Producto ya está en el carrito';
    } else {
        mysqli_query($condb, "INSERT INTO `cart`(`user_id`, `pid`, `name`, `price`, `image`) 
        VALUES ('$id_usuario', '$product_id', '$product_name', '$product_price', '$product_image')");
        $message[]='producto añadido al carrito exitosamente';
    }
}

/******** Eliminar productos a la lista de deseos ********/
if(isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    
    mysqli_query($condb, "DELETE FROM `cart` WHERE id = '$delete_id'") or die('query failed');
    header('location:cart.php') ;
}

/******** Eliminar productos a la lista de deseos ********/
if(isset($_GET['delete_all'])) {
    mysqli_query($condb, "DELETE FROM `cart` WHERE user_id = '$id_usuario'") or die('query failed');
    header('location:cart.php') ;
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
            $select_cart = mysqli_query($condb, "SELECT * FROM `cart` WHERE user_id='$id_usuario'") 
            or die('query failed');
            if (mysqli_num_rows($select_cart) > 0) {
                while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
            ?>
                    <div class="box">
                        <div class="icon">
                            <a href="cart.php?delete=<?php echo $fetch_cart['id'];?>" class="fa-regular fa-eye-slash"></a>
                            <a href="view_page.php?pid=<?php echo $fetch_cart['pid']; ?>" class="fa-solid fa-eye" ></a>
                        </div>
                        <img src="images/<?php echo $fetch_cart['image'] ?>">
                        <div class="price">₡<?php echo $fetch_cart['price'] ?>/-</div>
                        <div class="name"><?php echo $fetch_cart['name'] ?></div>
                        <form method="post">
                            <input type="hidden" name="update_quantity_id" value="<?php echo $fetch_cart['id'] ?>">
                            <div class="qty">
                                <input type="number" min="1" name="update_quantity" value="<?php echo $fetch_cart['quantity'] ?>">
                                <input type="submit" name="update_quantity_btn" value="Actualizar" class="bnt2">
                            </div>
                        </form>
                        <div class="total-amt">
                             Monto Total: <span><?php echo $total_amt=($fetch_cart['price']*$fetch_cart['quantity']);?></span>
                        </div>
                    </div>
            <?php
                $grand_total+= $total_amt;
                }
            } else {
                echo '
                    <div> 
                    <img> </img>
                    <p class="subtitulo">no hay productos en el carrito </p>
                    </div>
                ';
            }
            ?>
        </div>

        <div class="dlt">
            <a href="cart.php?delete_all" class="bnt2" onclick="return confirm('Estás seguro que quieres eliminar todo del carrito')">Eliminar Todo</a>
        </div>
        
        
        <div class="wishlist_total">
            
            
            <p>Total a pagar: <span>$<?php echo $grand_total?>/-</span></p>
            <a href="productos.php" class="bnt2"> Continuar comprando </a>
            <a href="checkout.php" class="bnt2 <?php echo ($grand_total > 1) ? '' : 'disabled'; ?>">Ir a pagar</a>

        </div>
    </div>
    <?php include 'footer.php' ?>

    
    <script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous"></script>
</body>

</html>
