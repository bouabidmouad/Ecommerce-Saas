<?php
require_once "../../../connection.php";

try {

    $permis=array('jpg','jpeg','png');

    if(isset($_POST['detail'])){

        $nom=$_POST['nom'];
        $email=$_POST['email'];
        $tele=$_POST['tele'];
        $adresse=$_POST['adresse'];
        $pays=$_POST['pays'];
        $ville=$_POST['ville'];

       
        

        

        if (isset($_FILES['logo'])) {

            $img1=$_FILES['logo'];
    
    
            //Images
            $nomImg1=$_FILES['logo']['name'];
            $typeImg1=$_FILES['logo']['type'];
            $tmp_emp1=$_FILES['logo']['tmp_name'];
            $errImg1=$_FILES['logo']['error'];
        
            $extImg1=explode('.', $nomImg1);
            $extActuelImg1=strtolower(end($extImg1));
        
            
            if (in_array($extActuelImg1, $permis)) {
                if ($errImg1 ===0) {
                        $nomImgNouv1=uniqid('logo_').".".$extActuelImg1;
                        $destImg1="../../../Store/images/store/".$nomImgNouv1;
                        $conn->prepare("UPDATE `store_info` SET `logo`=? WHERE `id_store`=1")->execute([$nomImgNouv1]);
                        move_uploaded_file($tmp_emp1, $destImg1);
                
                } else {
                    header('Location:../../app-settings-toc.php');
                    
                    
                        }
            }else{
                header('Location:../../app-settings-toc.php');
                            
            }
        }else{
            $nomImgNouv1=null;
        }

        if (isset($_FILES['favicon'])) {

            $img2=$_FILES['favicon'];
    
    
            //Images
            $nomImg2=$_FILES['favicon']['name'];
            $typeImg2=$_FILES['favicon']['type'];
            $tmp_emp2=$_FILES['favicon']['tmp_name'];
            $errImg2=$_FILES['favicon']['error'];
        
            $extImg2=explode('.', $nomImg2);
            $extActuelImg2=strtolower(end($extImg2));
        
            
            if (in_array($extActuelImg2, $permis)) {
                if ($errImg2 ===0) {
                        $nomImgNouv2=uniqid('favicon_').".".$extActuelImg2;
                        $destImg2="../../../Store/images/store/".$nomImgNouv2;
                        $conn->prepare("UPDATE `store_info` SET `favicon`=? WHERE `id_store`=1")->execute([$nomImgNouv2]);
                        move_uploaded_file($tmp_emp2, $destImg2);
                } else {
                    header('Location:../../app-product.php');
                    
                    
                        }
            }else{
                header('Location:../../app-product.php');
                            
            }
        }else{
            $nomImgNouv2=null;
        }
        
        $sql = "UPDATE `store_info` SET `nom_store`=?,`email`=?,`telephone`=?,`adresse`=?,`pays`=?,`ville`=? WHERE `id_store`=1";
        $conn->prepare($sql)->execute([$nom, $email, $tele, $adresse, $pays, $ville]);
        header('Location:../../app-settings-toc.php');
        
    }elseif (isset($_POST['rs'])) {
        $instagram=$_POST['instagram'];
        $twitter=$_POST['twitter'];
        $facebook=$_POST['facebook'];
        
        $sql = "UPDATE `store_info` SET `instagram`=?,`twitter`=?,`facebook`=? WHERE `id_store`=1";
        $conn->prepare($sql)->execute([$instagram, $twitter, $facebook]);
        header('Location:../../app-settings-toc.php');
        
    }elseif (isset($_POST['accueil'])) {

        $titre1=$_POST['titre1'];
        $titre2=$_POST['titre2'];

        if (isset($_FILES['accueil_img'])) {

            $img1=$_FILES['accueil_img'];
    
    
            //Images
            $nomImg1=$_FILES['accueil_img']['name'];
            $typeImg1=$_FILES['accueil_img']['type'];
            $tmp_emp1=$_FILES['accueil_img']['tmp_name'];
            $errImg1=$_FILES['accueil_img']['error'];
        
            $extImg1=explode('.', $nomImg1);
            $extActuelImg1=strtolower(end($extImg1));
        
            
            if (in_array($extActuelImg1, $permis)) {
                if ($errImg1 ===0) {
                        $nomImgNouv1=uniqid('accueil_').".".$extActuelImg1;
                        $destImg1="../../../Store/images/store/".$nomImgNouv1;
                        $conn->prepare("UPDATE `store_info` SET `accueil_img`=? WHERE `id_store`=1")->execute([$nomImgNouv1]);
                        move_uploaded_file($tmp_emp1, $destImg1);
                
                } else {
                    header('Location:../../app-settings-toc.php');
                    
                    
                        }
            }else{
                header('Location:../../app-settings-toc.php');
                            
            }
        }else{
            $nomImgNouv1=null;
        }
        
        $sql = "UPDATE `store_info` SET `titre1`=?,`titre2`=? WHERE `id_store`=1";
        $conn->prepare($sql)->execute([$titre1, $titre2]);
        header('Location:../../app-settings-toc.php');
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>