<?php
$connexion = mysqli_connect("localhost","root","","souq");
if(!$connexion) { 
    echo "Desolé, connexion à localhost impossible"; 
    exit; 
}

    session_start();
    $email=$_POST['email'];
    $mdp=$_POST['mdp'];

    $r=mysqli_query($connexion,"SELECT * FROM compte WHERE email LIKE '$email'");
    if(mysqli_num_rows($r)>0){
        $res=mysqli_fetch_row($r);
        $mdp1=$res[7];
        if (password_verify($mdp,$mdp1) ) {
            $_SESSION['id']=$res[0];
            $_SESSION['email']=$email;
            $_SESSION['nom']=$res[1]." ".$res[2];
            exit("good");
        } else {
            exit("Mot de passe incorrect");
        }
        
    }else{
        exit("Email incorrect");
    }





?>