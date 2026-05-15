<?php
require_once "../../../connection.php";

try {

    if(isset($_POST['change'])){

        $id_cmpt=$_POST['id_cmpt'];
        $act_mdp=$_POST['act_mdp'];
        
        $stmt1 = $conn->prepare("SELECT mdp FROM compte WHERE id_cmpt=$id_cmpt");
        $stmt1->execute();
        $count = $stmt1->fetchAll();
        foreach($count as $c){
             if (password_verify($act_mdp,$c[0])) {
                $nouv_mdp=$_POST['nouv_mdp'];    
                $conf_mdp=$_POST['conf_mdp'];
                    if (strcmp($nouv_mdp, $conf_mdp)==0) {

                        $mdp=password_hash($nouv_mdp, PASSWORD_DEFAULT);
                        $sql = "UPDATE `compte` SET `mdp`=? WHERE id_cmpt=?";
                        $conn->prepare($sql)->execute([$mdp, $id_cmpt]);
                        header('Location:../../app-settings-toc.php');

                    }else{
                        header('Location:../../app-settings-toc.php?err=2'); 
                    }

            }else{
                header('Location:../../app-settings-toc.php?err=1');
            } 
        
        }   
                                                
        
        
        
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>