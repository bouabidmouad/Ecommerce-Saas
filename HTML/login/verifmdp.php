<?php
session_start();
require_once "../../connection.php";

try {

    if(isset($_POST['mdp'])){

        $id_cmpt=$_SESSION['id'];
        $mdp=$_POST['mdp'];
        
        $stmt1 = $conn->prepare("SELECT mdp FROM compte WHERE id_cmpt=$id_cmpt");
        $stmt1->execute();
        $count = $stmt1->fetchAll();
        foreach($count as $c){
             if (password_verify($mdp,$c[0])) {
                exit("good");
            }else{
                exit("Mot de passe incorrect");
            } 
        
        }   
                                                
        
        
        
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>