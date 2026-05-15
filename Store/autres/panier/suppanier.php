<?php
session_start();

    if (isset($_POST['supp'])) {
        $id_prod=$_POST['id_prod'];
        $file=$_POST['file'];
        $key = array_search ($id_prod, $_SESSION['panier']);
        unset($_SESSION['panier'][$key]);
        if (count($_SESSION['panier'])==0) {
            unset($_SESSION['panier']);
        }
        
        
        
        if ($file=="panier.php" && count($_SESSION['panier'])==0) {
            header('Location:../../index.php');
        } else {
            header('Location:../../'.$file);
        }
        
        
    }

?>