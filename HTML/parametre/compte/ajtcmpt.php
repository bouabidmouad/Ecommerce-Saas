<?php
require_once "../../../connection.php";

try {

    if(isset($_POST['ajouter'])){

        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $email=$_POST['email'];
        $m=strtolower($nom.$prenom);
        $mdp=password_hash($m, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO `compte`(`nom`, `prenom`, `email`, `mdp`) VALUES (?,?,?,?)";
        $conn->prepare($sql)->execute([$nom, $prenom, $email, $mdp]);
        header('Location:../../app-settings-toc.php');
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>