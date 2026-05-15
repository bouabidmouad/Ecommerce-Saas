<?php
session_start();
require_once "../../../connection.php";

try {

    if(isset($_POST['valider'])){
        
        if ($_POST['coupon']==null) {
            $id_coupon=null;
        }else {
        
            $coupon=$_POST['coupon'];
            $sql="SELECT id_coupon FROM coupon WHERE code='$coupon'";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $cps = $stmt->fetchAll();
            if (!$cps) {
                $id_coupon=null;
            } else {
                foreach($cps as $cp) 
                { $id_coupon=$cp['id_coupon']; }
            }
        }

        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $telephone=$_POST['telepone'];
        $email=$_POST['email'];
        $adresse=$_POST['adresse'];
        $cp=$_POST['cp'];
        $ville=$_POST['ville'];
        $pays=$_POST['pays'];
        $typeliv=$_POST['typeliv'];
        $pay=$_POST['pay'];
        $total=$_POST['total'];

        $sql1="SELECT id_clt FROM client WHERE email='$email'";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->execute();
        $clts = $stmt1->fetchAll();
        if (!$clts) {

            $sql2 = "INSERT INTO `client`(`nom`, `prenom`, `email`, `telephone`, `adresse`, `codepostal`, `ville`, `pays`, `date_inscription`) VALUES (?,?,?,?,?,?,?,?,?)";
            $conn->prepare($sql2)->execute([$nom, $prenom, $email, $telephone, $adresse, $cp, $ville, $pays, date("Y-m-d")]);
            $id_clt=$conn->lastInsertId();
        } else {
            foreach($clts as $clt) 
            { $id_clt=$clt['id_clt']; }
        }

            $sql3 = "INSERT INTO `commande`(`date`, `id_clt`, `payement`, `total`) VALUES (?,?,?,?)";
            $conn->prepare($sql3)->execute([date("Y-m-d"), $id_clt, $pay, $total]);
            $id_cmnd=$conn->lastInsertId();

        foreach ($_SESSION['panier'] as $id_prod) {
            $qte=$_POST['q'.$id_prod];
            $prix=$_POST['p'.$id_prod];
            $pt=$qte*$prix;
            $sql4 = "INSERT INTO `panier`(`id_cmnd`, `id_prod`, `qte`, `prix`) VALUES (?,?,?,?)";
            $conn->prepare($sql4)->execute([$id_cmnd, $id_prod, $qte, $pt]);
        }

        $sql5 = "INSERT INTO `livraison`(`id_cmnd`, `adress_liv`, `type_liv`, `ville`, `code_postal`) VALUES (?,?,?,?,?)";
        $conn->prepare($sql5)->execute([$id_cmnd, $adresse, $typeliv, $ville, $cp]);

        unset($_SESSION['panier']);
        $_SESSION['succes']=="Votre commande a été effectuée avec succes";
        header('Location:../../index.php');
            
        


    }
} catch(PDOException $e) {
    echo $sql . "<br>" . $e->getMessage();
}