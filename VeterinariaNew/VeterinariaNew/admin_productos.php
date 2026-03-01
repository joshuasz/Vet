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

/********* Añadir productos a la BD ***********/
if (isset($_POST['add_product'])) {
    $product_name = mysqli_real_escape_string($condb, $_POST['name']);
    $product_price = mysqli_real_escape_string($condb, $_POST['price']);
    $product_detail = mysqli_real_escape_string($condb, $_POST['detail']);
    $tipoProducto = mysqli_real_escape_string($condb, $_POST['tipoProducto']);
    $image = $_FILES['image']['name'];
    $image_size = $_FILES['image']['size'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_folder = 'images/' . $image;

    $select_product_name = mysqli_query($condb, "SELECT name FROM `products` WHERE name = '$product_name'") or die('query failed');

    if (mysqli_num_rows($select_product_name) > 0) {
        $message[] = 'Producto ya existe';
    } else {
        $insert_product = mysqli_query($condb, "INSERT INTO `products` (`name`, `price`, `product_detail`, `tipoProducto`, `image`) 
            VALUES ('$product_name', '$product_price', '$product_detail', '$tipoProducto', '$image')") or die('query failed');

        if ($image_size > 20000000) {
            $message[] = 'El tamaño de la imagen es muy grande';
        } else {
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'Producto agregado exitosamente';
        }
    }
}





    /************** Borrar productos de la bd *****************/
    if(isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $select_delete_image = mysqli_query($condb, "SELECT image FROM `products` WHERE id = $delete_id") or 
        die('query failed');
        
        unlink('images/' . $fetch_delete_image['image']);


        mysqli_query($condb, "DELETE FROM `products` WHERE id = '$delete_id'") or die('query failed');
        mysqli_query($condb, "DELETE FROM `cart` WHERE pid = '$delete_id'") or die('query failed');
        mysqli_query($condb, "DELETE FROM `wishlist` WHERE pid = '$delete_id'") or die('query failed');

        header('location:admin_productos.php');

    }

    /*--------- actualizar productos ---------*/
    if (isset($_POST['update_product'])) {
        $update_p_id = $_POST['update_p_id'];
        $update_p_name = $_POST['update_p_name'];
        $update_p_price = $_POST['update_p_price'];
        $update_p_detail = $_POST['update_p_detail'];
        $update_p_img=$_FILES['update_p_image']['name'];
        $update_p_img_tmp_name = $_FILES['update_p_image']['tmp_name'];
        $update_p_img_folder = 'images/'.$update_p_img;

        $update_query = mysqli_query($condb, "UPDATE `products` SET id='$update_p_id', name='$update_p_name', 
        price='$update_p_price', product_detail='$update_p_detail', image='$update_p_img' WHERE id='$update_p_id'") 
        or die('query failed') ;


        if ($update_query) {
            move_uploaded_file($update_p_image_tmp_name, $update_p_image_folder);
            $message[]='producto actualizado correctamente';
            header('location:admin_productos.php');
        }else {
            $message[]='No se logró actualizar el producto correctamente';
        }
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
    <title>Panel Admin | Productos</title>
</head>
<body>
    <?php include 'admin_header.php'; ?>
    <?php
        if(isset($message)){
            foreach ($message as $msg) {
                echo '
                <div class="message">
                    <span></span>
                    <i class="fa-regular fa-circle-xmark" onclick="this.parentElement.remove()"></i>
                    ' . $msg . '
                </div>';   
            }
        }
        
    ?>
  <section class="add-products">
    <form method="post" action="" enctype="multipart/form-data">
        <h1 class="title">Añadir un nuevo producto</h1>
        <div class="input-field">
            <label>Nombre del producto</label>
            <input type="text" name="name" required>
        </div>
        <div class="input-field">
            <label>Precio del producto</label>
            <input type="number" name="price" required>
        </div>
        <div class="input-field">
            <label>Detalles del producto</label>
            <textarea name="detail" required></textarea>
        </div>
        <div class="input-field">
            <label>Detalles del producto</label>
            <select name="tipoProducto">
                <option selected value="Productos">Productos</option>
                <option value="Alimentos">Alimentos</option>
                <option value="Animales">Animales</option>
                <option value="Medicamentos">Medicamentos</option>
            </select>
        </div>
        <div class="input-field">
            <label>Imagen del producto</label>
            <input type="file" name="image" accept="images/jpg, images/png, images/jpeg, images/webp" required>
        </div>
        <input type="submit" name="add_product" value="Agregar producto" class="bnt">
    </form>
</section>





    <!-- seccion para ver los productos -->
    <section class="show-products">
    <div class="box-container">
        <?php
            $select_products = mysqli_query($condb, "SELECT * FROM `products`") or die('query failed');
            if(mysqli_num_rows($select_products) > 0) {
                while($fetch_products = mysqli_fetch_assoc($select_products)){
                    // Obtenemos el tipo de producto correspondiente
                    $tipoProducto = $fetch_products['tipoProducto'];
        ?>
        <div class="box">
            <img src="images/<?php echo $fetch_products['image']; ?>">
            <p>precio : ₡ <?php echo $fetch_products['price']; ?> </p>
            <h4><?php echo $fetch_products['name']; ?> </h4>
            <p class="detail">detalles : <?php echo $fetch_products['product_detail']; ?> </p>
            <p>Tipo de producto: <?php echo $tipoProducto; ?></p> <!-- Agregamos el tipo de producto -->
            <a href="admin_productos.php?edit=<?php echo $fetch_products['id'] ?>" class="edit">editar</a>
            <a href="admin_productos.php?delete=<?php echo $fetch_products['id'] ?>" class="delete"
                onclick="return conform('delete this product');">borrar</a>
        </div>
        <?php
                }
            }
        ?>
    </div>
    </section>


<section class="update-container">
    <?php
    if (isset($_GET['edit'])) {
        $edit_id = $_GET['edit'];
        $edit_query = mysqli_query($condb, "SELECT * FROM `products` WHERE id = $edit_id") or die('query failed');
        if (mysqli_num_rows($edit_query) > 0) {
            while ($fetch_edit = mysqli_fetch_assoc($edit_query)) {
                if (isset($_POST['update_product'])) {
                    $update_p_id = $_POST['update_p_id'];
                    $update_p_name = mysqli_real_escape_string($condb, $_POST['update_p_name']);
                    $update_p_price = mysqli_real_escape_string($condb, $_POST['update_p_price']);
                    $update_p_detail = mysqli_real_escape_string($condb, $_POST['update_p_detail']);
                    $update_p_tipoProducto = $_POST['update_p_tipoProducto'];

                    $update_query = "UPDATE `products` SET
                        `name` = '$update_p_name',
                        `price` = '$update_p_price',
                        `product_detail` = '$update_p_detail',
                        `tipoProducto` = '$update_p_tipoProducto'
                        WHERE `id` = $update_p_id";

                    if (mysqli_query($condb, $update_query)) {
                        echo "<script>alert('Producto actualizado exitosamente');</script>";
                    } else {
                        echo "<script>alert('Error al actualizar el producto');</script>";
                    }
                }
    ?>
                <form method="post" action="" enctype="multipart/form-data">
                    <img src="images/<?php echo $fetch_edit['image']; ?>">
                    <input type="hidden" name="update_p_id" value="<?php echo $fetch_edit['id']; ?>">
                    <input type="text" name="update_p_name" value="<?php echo $fetch_edit['name']; ?>">
                    <input type="number" min="0" name="update_p_price" value="<?php echo $fetch_edit['price']; ?>">
                    <textarea name="update_p_detail"><?php echo $fetch_edit['product_detail']; ?></textarea>
                    <div class="input-field">
                        <label> Tipo de producto</label>
                        <select name="update_p_tipoProducto">
                            <option value="Productos" <?php if ($fetch_edit['tipoProducto'] == 'Productos') echo 'selected'; ?>>Productos</option>
                            <option value="Alimentos" <?php if ($fetch_edit['tipoProducto'] == 'Alimentos') echo 'selected'; ?>>Alimentos</option>
                            <option value="Medicamentos" <?php if ($fetch_edit['tipoProducto'] == 'Medicamentos') echo 'selected'; ?>>Medicamentos</option>
                            <option value="Animales" <?php if ($fetch_edit['tipoProducto'] == 'Animales') echo 'selected'; ?>>Animales</option>
                        </select>
                    </div>
                    <input type="file" name="update_p_image" accept="images/jpg, images/png, images/jpeg, images/webp">
                    <input type="submit" name="update_product" value="Actualizar" class="edit">
                    <input type="reset" value="Cancelar" class="option-btn bnt" id="close-edit">
                </form>
    <?php
            }
        }
        echo "<script>document.querySelector('.update-container').style.display='block';</script>";
    }
    ?>
</section>



   
    
</body>
</html>