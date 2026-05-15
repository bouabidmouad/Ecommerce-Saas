<?php
session_start();

    if (isset($_POST['ajouter'])) {
        $id_prod=$_POST['id_prod'];


        if (isset($_SESSION['panier'])) {

            if (in_array($id_prod,$_SESSION['panier'])) {
                echo "<script>alert('Vous avez déja ajouter ce produit dans le panier !')</script>";
                header('Location:../../produit-detail.php?id='.$id_prod);
            }else{
                $count = count($_SESSION['panier']);
                $_SESSION['panier'][$count]=$id_prod;
                header('Location:../../produit-detail.php?id='.$id_prod);    
            }

        } else {

            $_SESSION['panier'][0]=$id_prod;

            header('Location:../../produit-detail.php?id='.$id_prod);
        }
            
    }

?>