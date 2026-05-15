<?php
    include_once('../../../connection.php');
    if (isset($_POST['id_liv'])) {
        $id_liv=$_POST['id_liv'];
        $stmt = $conn->prepare("SELECT prix FROM type_livraison WHERE id_liv=$id_liv");
        $stmt->execute();
        $infos = $stmt->fetchAll();
        foreach($infos as $info) 
        {   
            echo $info[0];
        }
    }elseif (isset($_POST['coupon'])) {
        $coupon=$_POST['coupon'];
        $stmt = $conn->prepare("SELECT type, remise, statut, date_debut, date_fin FROM coupon WHERE code='$coupon'");
        $stmt->execute();
        $infos = $stmt->fetchAll();
        if ($infos) {
            foreach($infos as $info) 
            {   
                if ($info[2]==1) {
                    if (date("Y-m-d")<=$info[4] && $info[3]<=date("Y-m-d")) {
                        $result=$info[0].";".$info[1];
                        echo $result;
                    }else {
                        echo "Ce coupon est expiré";
                    }
                } else {
                    echo "Ce coupon est désactivé";
                }
                
                    
                
            }
        } else {
            echo "Aucun coupon trouvé avec ce code";
        }
        
            
    }


?>