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
    <link rel="stylesheet" href="styles.css">
    
</head>

<body>
    <?php include 'header.php' ?>
    
    

    <!--banner-->

    <section class="banner">
        <div class="content-banner">
            <p>La mejor tienda veterinaria de Costa Rica</p>
            <h2>Productos para animales felices<br>¡Descubre nuestra tienda!</h2>
            <a href="#"> ¡Visítanos ahora!</a>
        </div>
    </section>

    <!-- cards feature -->
<main class="main-content">
    <section class="container container-features">
        <div class="card-feature">
            <i class="fa-solid fa-heart"></i>
            <div class="feature-content">
                <span>Bienestar animal en un clic</span>
                <p>¡Visítanos!</p>
            </div>
        </div>

        <div class="card-feature">
            <i class="fa-solid fa-paw"></i>
            <div class="feature-content">
                <span>Accesorios y amor para tu mejor amigo</span>
                <p>¡Ven ya!</p>
            </div>
        </div>

        <div class="card-feature">
            <i class="fa-solid fa-stethoscope"></i>
            <div class="feature-content">
                <span>Productos veterinarios confiables</span>
                <p>¡Conócenos!</p>
            </div>
        </div>
    </section>
</main>


        <!-- store categories-->
        <section class="container top-categories">
            <h1 class="heading-1">Nuestra tienda</h1>
            <div class="container-categories">
                <div class="card-category category-tienda">
                    <p>Productos</p>
                    <span><a href="productos.php">Ver más</a></span>
                </div>

                <div class="card-category category-medicamentos">
                    <p>Alimentos</p>
                    <span><a href="alimentos.php">Ver más</a></span>
                </div>

                <div class="card-category category-alimentos">
                    <p>Animales</p>
                    <span><a href="animales.php">Ver más</a></span>
                </div>

                <div class="card-category category-animales">
                    <p>Medicamentos</p>
                    <span><a href="medicamentos.php">Ver más</a></span>
                </div>
            </div>
        </section>


        <!-- gallery-->

        <section class="gallery">
            <img 
            src="img/gallery1.png"
            alt="Gallery Img1"
            class="gallery-img-1"
            /><img 
            src="img/gallery2.jpg" 
            alt="Gallery Img2" 
            class="gallery-img-2"
            /><img 
            src="img/gallery3.jpg" 
            alt="Gallery Img3" 
            class="gallery-img-3"
            /><img 
            src="img/gallery4.jpg" 
            alt="Gallery Img4" 
            class="gallery-img-4"
            /><img 
            src="img/gallery5.jpg" 
            alt="Gallery Img5" 
            class="gallery-img-5"/>
        </section>


        
    </main>

<?php include 'footer.php' ?>

    

<script src="https://kit.fontawesome.com/81581fb069.js" crossorigin="anonymous">

    </script>
</body>
</html>


