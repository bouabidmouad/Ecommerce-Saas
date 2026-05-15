<ul class="header-cart-wrapitem w-full" style="width:100%;">
<?php
    
    if (isset($_SESSION['panier'])) {
        $total=0;
        foreach ($_SESSION['panier'] as $id_prod) {
                $sql="SELECT * FROM produit WHERE id_prod=$id_prod";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $prods = $stmt->fetchAll();
                foreach($prods as $prod) 
                { $total+=$prod['prix'];
    ?>

            
    

        <li class="header-cart-item flex-w flex-t m-b-12">
            
            <div class="header-cart-item-img">
                <img src="./images/produit/<?php echo $prod['image1'];?>" alt="IMG">
            </div>
            <div class="row">
            <div class="col col-9 header-cart-item-txt p-t-8">
                <a href="produit-detail.php?id=<?php echo $prod['id_prod'];?>" class="header-cart-item-name m-b-18 hov-cl1 trans-04">
                    <?php echo $prod['nom'];?>
                </a>

                <span class="header-cart-item-info">
                    1 x <?php echo $prod['prix'];?> MAD
                </span>
                
            </div>	
            <div class="col col-3 header-cart-item-txt p-t-8">
                <form action="./autres/panier/suppanier.php" method="post">
                    <input type="hidden" name="file" value="<?php echo $file;?>">
                    <input type="hidden" name="id_prod" value="<?php echo $prod['id_prod'];?>">
                    <button type="submit" name="supp"><i class="zmdi zmdi-close"></i></button>
                </form>
            </div>
            </div>
        </li>
    
    <?php	}
        }	?>
</ul>
<div class="w-full">
    <div class="header-cart-total w-full p-tb-40">
        Total: <?php echo $total;?> MAD
    </div>

    <div class="header-cart-buttons flex-w w-full">
        <a href="panier.php" class="flex-c-m stext-101 cl0 size-107 bg3 bor2 hov-btn3 p-lr-15 trans-04 m-r-8 m-b-10">
            Acheter
        </a>
    </div>
</div>
<?php
} else {?>
    <div class="w-full" style="margin-top: 200px; color: #879093; ">
        <span class=" cl2" >
            <h4><b> Le panier est vide</b></h4>
        </span>
    </div>
<?php } ?>
				