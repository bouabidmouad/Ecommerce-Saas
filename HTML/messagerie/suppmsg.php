<?php
require_once "../../connection.php";
try {
    if (isset($_POST['supp'])) {
        $id_message=$_POST['id_message'];
        $sql = "DELETE FROM `messagerie` WHERE id_message=?";
        $conn->prepare($sql)->execute([$id_message]);
        header('Location:../app-inbox-list.php');
    }
    
    elseif(isset($_POST["id"])){
        foreach($_POST["id"] as $id)
        {   
            $sql = "DELETE FROM `messagerie` WHERE id_message=?";
            $conn->prepare($sql)->execute([$id]);
            
        }
        header('Location:../app-inbox-list.php');
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}    
?>