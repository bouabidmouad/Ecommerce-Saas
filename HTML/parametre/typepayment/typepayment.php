<?php
require_once "../../../connection.php";

try {

    if(isset($_POST['etat'])){
        $etat=$_POST['etat'];
        $type=$_POST['type'];
        if ($type==1) {
            $sql = "UPDATE `payement_info` SET `cod`=? WHERE id_info=1";
        }elseif ($type==2) {
            $sql = "UPDATE `payement_info` SET `paypal`=? WHERE id_info=1";
        }else {
            $sql = "UPDATE `payement_info` SET `stripe`=? WHERE id_info=1";
        }   
        $conn->prepare($sql)->execute([$etat]);     
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>