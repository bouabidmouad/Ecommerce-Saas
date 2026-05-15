<?php
require_once "../../connection.php";

try {

    if(isset($_POST['modifier'])){
        $id_prod=$_POST['id_prod'];
        $nom=$_POST['nom'];
        $description=htmlspecialchars($_POST['description']);
        $prix=$_POST['prix'];
        $comp_prix=$_POST['comp_prix'];
        $sku=$_POST['sku'];
        $qte=$_POST['qte'];
        $visibilite=$_POST['visibilite'];

        if ($visibilite=="Publié") {
            $date=date("Y-m-d");
        }elseif ($visibilite=="Programmé") {
            $date=$_POST['date'];
        }else {
            $date=null;
        }
        $id_cat=$_POST['id_cat'];

        $permis=array('jpg','jpeg','png');

        if (isset($_FILES['img1'])) {

            $img1=$_FILES['img1'];
    
    
            //Images
            $nomImg1=$_FILES['img1']['name'];
            $typeImg1=$_FILES['img1']['type'];
            $tmp_emp1=$_FILES['img1']['tmp_name'];
            $errImg1=$_FILES['img1']['error'];
        
            $extImg1=explode('.', $nomImg1);
            $extActuelImg1=strtolower(end($extImg1));
        
            
            if (in_array($extActuelImg1, $permis)) {
                if ($errImg1 ===0) {
                        $nomImgNouv1=uniqid('produit_').".".$extActuelImg1;
                        $destImg1="../../Store/images/produit/".$nomImgNouv1;
                        $conn->prepare("UPDATE `produit` SET `image1`=? WHERE `id_prod`=?")->execute([$nomImgNouv1, $id_prod]);
                        move_uploaded_file($tmp_emp1, $destImg1);
                
                } else {
                    header('Location:../app-product.php');
                    
                    
                        }
            }else{
                header('Location:../app-product.php');
                            
            }
        }else{
            $nomImgNouv1=null;
        }

        if (isset($_FILES['img2'])) {

            $img2=$_FILES['img2'];
    
    
            //Images
            $nomImg2=$_FILES['img2']['name'];
            $typeImg2=$_FILES['img2']['type'];
            $tmp_emp2=$_FILES['img2']['tmp_name'];
            $errImg2=$_FILES['img2']['error'];
        
            $extImg2=explode('.', $nomImg2);
            $extActuelImg2=strtolower(end($extImg2));
        
            
            if (in_array($extActuelImg2, $permis)) {
                if ($errImg2 ===0) {
                        $nomImgNouv2=uniqid('produit_').".".$extActuelImg2;
                        $destImg2="../../Store/images/produit/".$nomImgNouv2;
                        $conn->prepare("UPDATE `produit` SET `image2`=? WHERE `id_prod`=?")->execute([$nomImgNouv2, $id_prod]);
                        move_uploaded_file($tmp_emp2, $destImg2);
                } else {
                    header('Location:../app-product.php');
                    
                    
                        }
            }else{
                header('Location:../app-product.php');
                            
            }
        }else{
            $nomImgNouv2=null;
        }

        if (isset($_FILES['img3'])) {

            $img3=$_FILES['img3'];
    
    
            //Images
            $nomImg3=$_FILES['img3']['name'];
            $typeImg3=$_FILES['img3']['type'];
            $tmp_emp3=$_FILES['img3']['tmp_name'];
            $errImg3=$_FILES['img3']['error'];
        
            $extImg3=explode('.', $nomImg3);
            $extActuelImg3=strtolower(end($extImg3));
        
            
            if (in_array($extActuelImg3, $permis)) {
                if ($errImg3 ===0) {
                        $nomImgNouv3=uniqid('produit_').".".$extActuelImg3;
                        $destImg3="../../Store/images/produit/".$nomImgNouv3;
                        $conn->prepare("UPDATE `produit` SET `image3`=? WHERE `id_prod`=?")->execute([$nomImgNouv3, $id_prod]);
                        move_uploaded_file($tmp_emp3, $destImg3);
                } else {
                    header('Location:../app-product.php');
                    
                    
                        }
            }else{
                header('Location:../app-product.php');
                            
            }
        }else{
            $nomImgNouv3=null;
        }

        if (isset($_FILES['img4'])) {

            $img4=$_FILES['img4'];
    
    
            //Images
            $nomImg4=$_FILES['img4']['name'];
            $typeImg4=$_FILES['img4']['type'];
            $tmp_emp4=$_FILES['img4']['tmp_name'];
            $errImg4=$_FILES['img4']['error'];
        
            $extImg4=explode('.', $nomImg4);
            $extActuelImg4=strtolower(end($extImg4));
        
            
            if (in_array($extActuelImg4, $permis)) {
                if ($errImg4 ===0) {
                        $nomImgNouv4=uniqid('produit_').".".$extActuelImg4;
                        $destImg4="../../Store/images/produit/".$nomImgNouv4;
                        $conn->prepare("UPDATE `produit` SET `image4`=? WHERE `id_prod`=?")->execute([$nomImgNouv4, $id_prod]);
                        move_uploaded_file($tmp_emp4, $destImg4);
                } else {
                    header('Location:../app-product.php');
                    
                    
                        }
            }else{
                header('Location:../app-product.php');
                            
            }
        }else{
            $nomImgNouv4=null;
        }
        
        $sql = "UPDATE `produit` SET `nom`=?,`description`=?,`prix`=?,`comp_prix`=?,`sku`=?,`qte`=?,`visibilite`=?,`date_pub`=?,`id_cat`=? WHERE `id_prod`=?";
        $conn->prepare($sql)->execute([$nom, $description, $prix, $comp_prix, $sku, $qte, $visibilite, $date, $id_cat, $id_prod]);
        move_uploaded_file($tmp_emp1, $destImg1);
        move_uploaded_file($tmp_emp2, $destImg2);
        move_uploaded_file($tmp_emp3, $destImg3);
        move_uploaded_file($tmp_emp4, $destImg4);
        header('Location:../app-product.php');
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>