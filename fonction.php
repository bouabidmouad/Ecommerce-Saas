<?php 
  function remplir($req)
{
  include '../connection.php';
  
  $stmt = $conn->prepare($req);
    $stmt->execute();
    $users = $stmt->fetchAll();
    foreach($users as $user) 
    { 
      echo "<option value=".$user[0].">".$user[1]."</option>";
    }
} 
function remplir_liv($req)
{
  include '../connection.php';
  
  $stmt = $conn->prepare($req);
    $stmt->execute();
    $users = $stmt->fetchAll();
    foreach($users as $user) 
    { 
      echo "<option value=".$user[0].">".$user[1]."(".$user[2]."/".$user[3]." jour)</option>";
    }
} 

function remplir2($req,$id)
{
  include '../connection.php';
  
  $stmt = $conn->prepare($req);
    $stmt->execute();
    $users = $stmt->fetchAll();
    foreach($users as $user) 
    { 
      if ($user[0]==$id) {
        echo "<option value=".$user[0]." selected>".$user[1]."</option>";
      } else {
        echo "<option value=".$user[0].">".$user[1]."</option>";
      }
      
      
    }
} 

function suppImg($id_prod)
{       include "../../connection.php";
        $stmt=$conn->prepare("SELECT image1, image2, image3, image4 FROM produit WHERE id_prod=?");
        $stmt->execute([$id_prod]);
        $imgs=$stmt->fetchAll();
        foreach($imgs as $img) 
        {  
            if ($img['image1']!=null) {
              unlink("../../Store/images/produit/".$img['image1']); 
            }
            if ($img['image2']!=null) {
              unlink("../../Store/images/produit/".$img['image2']); 
            }if ($img['image3']!=null) {
              unlink("../../Store/images/produit/".$img['image3']); 
            }if ($img['image4']!=null) {
              unlink("../../Store/images/produit/".$img['image4']); 
            }
        } 
}
?>