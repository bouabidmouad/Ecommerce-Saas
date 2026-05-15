<?php
require_once "../../../connection.php";

try {
    if (isset($_POST['enrg'])) {
        $propos=$_POST['propos'];
        
        $sql = "UPDATE `store_info` SET `propos`=? WHERE `id_store`=1";
        $conn->prepare($sql)->execute([$propos]);
        header('Location:../../app-settings-toc.php');
        echo "good";
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>