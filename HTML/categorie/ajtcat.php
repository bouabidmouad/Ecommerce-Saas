<?php
require_once "../../connection.php";

try {

    if(isset($_POST['ajouter'])){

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
        
        $sql = "INSERT INTO `categorie`(`label`, `description`, `visibilite`, `date_pub`) VALUES (?,?,?,?)";
        $conn->prepare($sql)->execute([$label, $description, $visibilite, $date]);
        header('Location:../app-category.php');
        
    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}



?>