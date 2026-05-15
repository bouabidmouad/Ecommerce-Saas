<?php
require_once "../../../connection.php";

try {

    if(isset($_POST['ajouter'])){

        $nom=$_POST['nom'];
        $compagnie=$_POST['compagnie'];
        $duree=$_POST['duree'];
        $prix=$_POST['prix'];
        
        $sql = "INSERT INTO `type_livraison`(`nom`, `compagnie`, `duree`, `date`, `prix`) VALUES (?,?,?,?,?)";
        $conn->prepare($sql)->execute([$nom, $compagnie, $duree, date("Y-m-d"), $prix]);
        header('Location:../../app-settings-toc.php');
        
    }elseif (isset($_POST['modifier'])) {

        $id_liv=$_POST['id_liv'];
        $nom=$_POST['nom'];
        $compagnie=$_POST['compagnie'];
        $duree=$_POST['duree'];
        $prix=$_POST['prix'];

        $sql = "UPDATE `type_livraison` SET `nom`=?,`compagnie`=?,`duree`=?, `date`=?, `prix`=? WHERE id_liv=?";
        $conn->prepare($sql)->execute([$nom, $compagnie, $duree, date("Y-m-d"), $prix, $id_liv]);
        header('Location:../../app-settings-toc.php');

    }elseif (isset($_POST['supp'])) {

        $id_liv=$_POST['id_liv'];
        $sql = "DELETE FROM `type_livraison` WHERE id_liv=?";
        $conn->prepare($sql)->execute([$id_liv]);
        header('Location:../../app-settings-toc.php');
    }
    
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>