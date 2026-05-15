<?php

include_once '../../connection.php';

$idclient = $_POST['idclient'];

if(isset($_POST['btn-sup'])){


$q="delete from client where id_clt='$idclient' ";
$conn -> exec($q);

Header("location: ../app-customers-list.php");


}else{

    echo"erreur";

}



?>