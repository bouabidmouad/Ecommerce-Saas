<?php
require_once "../../../connection.php";

try {

    if(isset($_POST['enrg'])){

        $id_cmpt=$_POST['id_cmpt'];
        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $tele=$_POST['tele'];
        $email=$_POST['email'];
        $pays=$_POST['pays'];
        $ville=$_POST['ville'];      

        
        $sql = "UPDATE `compte` SET `nom`=?,`prenom`=?,`email`=?,`telephone`=?,`pays`=?,`ville`=? WHERE id_cmpt=?";
        $conn->prepare($sql)->execute([$nom, $prenom, $email, $tele, $pays, $ville, $id_cmpt]);
        header('Location:../../app-settings-toc.php');
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>