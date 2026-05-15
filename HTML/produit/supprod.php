<?php
require_once "../../connection.php";
include_once "../../fonction.php";
try {
    if (isset($_POST['supp'])) {
        $id_prod=$_POST['id_prod'];
        suppImg($id_prod);
        $sql = "DELETE FROM `produit` WHERE id_prod=?";
        $conn->prepare($sql)->execute([$id_prod]);
        header('Location:../app-products-list.php');
    }
    
    elseif(isset($_POST["id"])){
        foreach($_POST["id"] as $id)
        {   suppImg($id);
            $sql = "DELETE FROM `produit` WHERE id_prod=?";
            $conn->prepare($sql)->execute([$id]);
            
        }
        header('Location:../app-products-list.php');
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}    
?>