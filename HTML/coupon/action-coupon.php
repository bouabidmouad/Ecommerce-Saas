<?php

include_once '../../connection.php';
if(isset($_POST['id_cpn'])){
    $id_coupon = $_POST['id_cpn'];
}elseif(isset($_POST['id'])){
    $id_coupon = $_POST['id'];

};




if(isset($_POST['btn-ajouter'])){

$code = $_POST['code'];
$type = $_POST['type'];
$remise = filter_var($_POST['remise'],FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION);
$status = $_POST['status'];
$date_debut = date("Y-m-d", strtotime($_POST['date_debut']));
$date_fin = date("Y-m-d", strtotime($_POST['date_fin']));

    $q = "insert into coupon values('','$code','$type','$remise','$status','$date_debut','$date_fin')";

    $conn->exec($q);

    header("location: ../app-coupon.php");

}elseif(isset($_POST['btn-sup'])){

    $q = "delete from coupon where id_coupon='$id_coupon'";

    $conn->exec($q);

    header("location: ../app-coupons-list.php");

}elseif(isset($_POST['btn-modifier'])){

    $code = $_POST['code'];
    $type = $_POST['type'];
    $remise = filter_var($_POST['remise'],FILTER_SANITIZE_NUMBER_FLOAT,FILTER_FLAG_ALLOW_FRACTION);
    $status = $_POST['status'];
    $date_debut = date("Y-m-d", strtotime($_POST['date_debut']));
    $date_fin = date("Y-m-d", strtotime($_POST['date_fin']));


    $q = "UPDATE coupon SET `code` = '$code', `type` = '$type', `remise` = '$remise', `statut` = '$status', `date_debut` = '$date_debut', `date_fin` = '$date_fin' WHERE id_coupon='$id_coupon'";

    $stmt = $conn->prepare($q);

    $stmt->execute();

    header("location: ../app-coupons-list.php");

}else{
    echo 'erreur</br>';
}

/*

if(isset($_POST['btn-modifier'])){
    echo 'btn modifier is set. </br>';
}elseif(isset($_POST['btn-ajouter'])){
    echo 'btn ajouter is set. </br>';
}elseif(isset($_POST['btn-sup'])){
    echo 'btn supprimer is set. </br>';
}else{
    echo 'no btn is set. </br>';
};


*/





?>