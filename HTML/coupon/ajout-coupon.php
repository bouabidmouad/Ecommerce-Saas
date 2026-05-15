<?php

include_once '../connection.php';


$code = $_POST[''];
$type = $_POST[''];
$remise = $_POST[''];
$statut = $_POST[''];
$date_debut = $_POST[''];
$date_fin = $_POST[''];


if(isset($_POST['btn-ajouter'])){

    $q = "insert into coupon values('$code','$type','$remise','$statut','$date_debut','$date_fin')";

    $conn->exec($q);
}else{
    echo 'erreur';
}







?>