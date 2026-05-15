<?php
require_once "../../connection.php";

try {

    if(isset($_POST['envoyer'])){

        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $email=$_POST['email'];
        $objet=$_POST['objet'];
        $msg=$_POST['msg'];

        
        $sql = "INSERT INTO `messagerie`(`nom_exp`, `prenom_exp`, `email_exp`, `objet`, `message`, `date`) VALUES (?,?,?,?,?,?)";
        $conn->prepare($sql)->execute([$nom, $prenom, $email, $objet, $msg, date("Y-m-d")]);
        header('Location:../contact.php');
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>