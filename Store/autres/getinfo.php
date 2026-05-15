<?php 
    include_once('../connection.php');

    $stmt = $conn->prepare("SELECT * FROM store_info WHERE id_store=1");
    $stmt->execute();
    $infos = $stmt->fetchAll();
    foreach($infos as $info) 
    {   
        $nom=$info['nom_store'];
        $email=$info['email'];
        $telephone=$info['telephone'];
        $adresse=$info['adresse'];
        $pays=$info['pays'];
        $ville=$info['ville'];
        $logo=$info['logo'];
        $favicon=$info['favicon'];
        $instagram=$info['instagram'];
        $twitter=$info['twitter'];
        $facebook=$info['facebook'];
        $titre1=$info['titre1'];
        $titre2=$info['titre2'];
        $accueil_img=$info['accueil_img'];
        $propos=$info['propos'];

    }
?>