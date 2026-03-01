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
    /************** Borrar usuarios de la bd *****************/
    if(isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        
        mysqli_query($condb, "DELETE FROM `Usuarios` WHERE id = '$delete_id'") or die('query failed');
        header('location:admin_usuarios.php') ;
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
        if(isset($message)){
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

    <section class="order-container" >
        <h1 class="title">Usuarios totales registrados.</h1>
      <div class="box-container">
      <?php
                $select_users = mysqli_query($condb, "SELECT * FROM `Usuarios`") or die('query failed');
                if(mysqli_num_rows($select_users)>0){
                    while ($fetch_users = mysqli_fetch_assoc($select_users)) {
                    
            ?>
    <div class="box">
        <p>Id de usuario: <span><?php echo $fetch_users['id']; ?></span></p>
        <p>Nombre de usuario: <span><?php echo $fetch_users['nombre']; ?></span></p>
        <p>Email de usuario: <span><?php echo $fetch_users['email']; ?></span></p>
        <p>Tipo de usuario: <span><?php echo $fetch_users['tipo_usuario']; ?></span></p>
        <a href="admin_usuarios.php?delete=<?php echo $fetch_users['id']; ?>" class="delete" 
                        onclick="return confirm('delete this')">Borrar</a>
    </div>


          <?php
                    }
                }

            ?>


      </div>
    </section>



    
</body>
</html>