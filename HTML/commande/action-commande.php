<?php



include_once '../../connection.php';

$idcmd = $_POST['idcmd'];

if(isset($_POST['btn-sup'])){


$q="delete from commande c, panier p where c.id_cmnd = p.id_cmnd and id_cmnd='$idcmd' ";
$conn -> exec($q);

Header("location: ../app-orders-list.php");


}else{

    echo"erreur";

}





?>