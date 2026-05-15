<?php
require_once "../../connection.php";

try {
    if (isset($_POST['supp'])) {
        $id_cat=$_POST['id_cat'];
        $sql = "DELETE FROM `categorie` WHERE id_cat=?";
        $conn->prepare($sql)->execute([$id_cat]);
        header('Location:../app-categories-list.php');
    }
    
    elseif(isset($_POST["id"])){
        foreach($_POST["id"] as $id)
        {
            $sql = "DELETE FROM `categorie` WHERE id_cat=?";
            $conn->prepare($sql)->execute([$id]);
            
        }
        header('Location:../app-categories-list.php');
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}    
?>