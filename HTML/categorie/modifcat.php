<?php
require_once "../../connection.php";

try {

    if(isset($_POST['modifier'])){
        $id_cat=$_POST['id_cat'];
        $label=$_POST['label'];
        $description=htmlspecialchars($_POST['description']);
        
        $visibilite=$_POST['visibilite'];

        if ($visibilite=="Publié") {
            $date=date("Y-m-d");
        }elseif ($visibilite=="Programmé") {
            $date=$_POST['date'];
        }else {
            $date=null;
        }

        $catpar=$_POST['catpar'];
        
        $sql = "UPDATE `categorie` SET `label`=?,`description`=?,`visibilite`=?,`date_pub`=?,`cat_parent`=? WHERE id_cat=?";
        $conn->prepare($sql)->execute([$label, $description, $visibilite, $date, $catpar, $id_cat]);
        header('Location:../app-categories-list.php');
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>