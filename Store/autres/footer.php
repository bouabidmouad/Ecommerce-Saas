<!-- Footer -->
<footer class="bg3 p-t-75 p-b-32">
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-lg-3 p-b-50">
                <h4 class="stext-301 cl0 p-b-30">
                    Catégories
                </h4>
                
                <ul>
                    <?php 
                        include_once('../connection.php');

                        $stmt = $conn->prepare("SELECT * FROM categorie");
                        $stmt->execute();
                        $cats = $stmt->fetchAll();
                        foreach($cats as $cat) 
                        {   
                            if ($cat['date_pub']!=null && $cat['date_pub'] <= date("Y-m-d")) {
                            ?>
                            <li class="p-b-10">
                                <a href="produit.php?id=<?php echo $cat['id_cat'];?>" class="stext-107 cl7 hov-cl1 trans-04">
                                <?php echo $cat['label'];?>
                                </a>
                            </li>
                    <?php  }}?>
                </ul>
            </div>

            <div class="col-sm-6 col-lg-3 p-b-50">
                <h4 class="stext-301 cl0 p-b-30">
                    Contact
                </h4>

                <div class="">
                    <a href="<?php echo $instagram;?>" class="fs-18 cl7 hov-cl1 trans-04 m-r-16">
                        <i class="fa fa-instagram"></i>
                    </a>
                    <a href="<?php echo $twitter;?>" class="fs-18 cl7 hov-cl1 trans-04 m-r-16">
                        <i class="fa fa-twitter"></i>
                    </a>
                    <a href="<?php echo $facebook;?>" class="fs-18 cl7 hov-cl1 trans-04 m-r-16">
                        <i class="fa fa-facebook"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="p-t-40">
            <div class="flex-c-m flex-w p-b-18">
                <a href="#" class="m-all-1">
                    <img src="images/icons/icon-pay-01.png">
                </a>

                <a href="#" class="m-all-1">
                    <img src="images/icons/icon-pay-02.png">
                </a>

                <a href="#" class="m-all-1">
                    <img src="images/icons/icon-pay-03.png">
                </a>

                <a href="#" class="m-all-1">
                    <img src="images/icons/icon-pay-04.png">
                </a>

                <a href="#" class="m-all-1">
                    <img src="images/icons/icon-pay-05.png">
                </a>
            </div>
        </div>
    </div>
</footer>