<?php
$servername="bywn20kkjohk8amvxcyn-mysql.services.clever-cloud.com";
$username="uttwjy4pbsqiglfi";
$password="S1IBpBYrFML3d2Lcuu1d";
$database="bywn20kkjohk8amvxcyn";
$condb=mysqli_connect($servername, $username, $password,$database);
if(!$condb){
echo "Conexion fallida";    
}
?>