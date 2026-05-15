<?php 
	require_once './autres/getinfo.php';
	session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<title>Home</title>

	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="icon" type="image/png" href="./images/store/<?php echo $favicon;?>"/>

	<link rel="stylesheet" type="text/css" href="vendor/bootstrap/css/bootstrap.min.css">

	<link rel="stylesheet" type="text/css" href="fonts/font-awesome-4.7.0/css/font-awesome.min.css">

	<link rel="stylesheet" type="text/css" href="fonts/iconic/css/material-design-iconic-font.min.css">

	<link rel="stylesheet" type="text/css" href="fonts/linearicons-v1.0.0/icon-font.min.css">

	<link rel="stylesheet" type="text/css" href="vendor/animate/animate.css">

	<link rel="stylesheet" type="text/css" href="vendor/css-hamburgers/hamburgers.min.css">

	<link rel="stylesheet" type="text/css" href="vendor/animsition/css/animsition.min.css">

	<link rel="stylesheet" type="text/css" href="vendor/select2/select2.min.css">

	<link rel="stylesheet" type="text/css" href="vendor/daterangepicker/daterangepicker.css">

	<link rel="stylesheet" type="text/css" href="vendor/slick/slick.css">

	<link rel="stylesheet" type="text/css" href="vendor/MagnificPopup/magnific-popup.css">

	<link rel="stylesheet" type="text/css" href="vendor/perfect-scrollbar/perfect-scrollbar.css">

	<link rel="stylesheet" type="text/css" href="css/util.css">

	<link rel="stylesheet" type="text/css" href="css/main.css">

</head>
<body class="animsition">
	
	<header class="header-v4">
		<div class="container-menu-desktop">
			<div class="top-bar">
				<div class="content-topbar flex-sb-m h-full container">
					<div class="left-top-bar">
						
					</div>

					<div class="right-top-bar flex-w h-full">

						<a href="../HTML/auth-sign-in.php" class="flex-c-m trans-04 p-lr-25">
							Connectez vous
						</a>
					</div>
				</div>
			</div>

			<div class="wrap-menu-desktop">
				
				<nav class="limiter-menu-desktop container">
					
					<a href="index.php" class="logo">
						<img src="./images/store/<?php echo $logo;?>" alt="LOGO">
					</a>

					<div class="menu-desktop">
						<ul class="main-menu">
							<li>
								<a href="index.php">Accueil</a>
							</li>

							<li class="active-menu">
								<a href="produit.php">Boutique</a>
							</li>

							<li>
								<a href="aprop.php">À propos de nous</a>
							</li>

							<li>
								<a href="contact.php">Contact</a>
							</li>
						</ul>
					</div>	
					<?php
					if (isset($_SESSION['panier'])) {
						$count = count($_SESSION['panier']);
					}else{
						$count=0;
					}?>
					<div class="wrap-icon-header flex-w flex-r-m">
						<div class="icon-header-item cl2 hov-cl1 trans-04 p-l-22 p-r-11 icon-header-noti js-show-cart" data-notify="<?php echo $count;?>">
							<i class="zmdi zmdi-shopping-cart"></i>
						</div>
					</div>
				</nav>
			</div>	
		</div>

		<!-- Header Mobile -->
		<div class="wrap-header-mobile">	
			<div class="logo-mobile">
				<img src="./images/store/<?php echo $logo;?>" alt="LOGO">
			</div>

			<!-- Icon header -->
			<div class="wrap-icon-header flex-w flex-r-m m-r-15">
				<div class="icon-header-item cl2 hov-cl1 trans-04 p-r-11 p-l-10 icon-header-noti js-show-cart" data-notify="<?php echo $count;?>">
					<i class="zmdi zmdi-shopping-cart"></i>
				</div>
			</div>

			<!-- Button show menu -->
			<div class="btn-show-menu-mobile hamburger hamburger--squeeze">
				<span class="hamburger-box">
					<span class="hamburger-inner"></span>
				</span>
			</div>
		</div>


		<div class="menu-mobile">

			<ul class="main-menu-m">
				<li class="active-menu">
					<a href="index.php">Accueil</a>
				</li>

				<li>
					<a href="produit.php">Boutique</a>
				</li>

				<li>
					<a href="aprop.php">À propos de nous</a>
				</li>

				<li>
					<a href="contact.php">Contact</a>
				</li>
			</ul>
		</div>
	</header>

	<div class="wrap-header-cart js-panel-cart">
		<div class="s-full js-hide-cart"></div>

		<div class="header-cart flex-col-l p-l-65 p-r-25">
			<div class="header-cart-title flex-w flex-sb-m p-b-8">
				<span class="mtext-103 cl2">
					Votre Panier
				</span>

				<div class="fs-35 lh-10 cl2 p-lr-5 pointer hov-cl1 trans-04 js-hide-cart">
					<i class="zmdi zmdi-close"></i>
				</div>
			</div>
			
			<div class="header-cart-content flex-w js-pscroll">
				<?php 
				if (isset($_GET['id'])) {
					$file=basename(__FILE__, '.php').".php?id=".$_GET['id'];
				}else {
					$file=basename(__FILE__, '.php').".php";
				}
				require_once './autres/panier/affpanier.php'; ?>
			</div>
		</div>
	</div>

	
	<!-- Product -->
	<div class="bg0 m-t-23 p-b-140">
		<div class="container">
			<div class="flex-w flex-sb-m p-b-52">
				<div class="flex-w flex-l-m filter-tope-group m-tb-10">
					<a class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 how-active1" href="./produit.php">
						Tout Les Produits
					</a>
					<?php 
                        include_once('../connection.php');

                        $stmt = $conn->prepare("SELECT * FROM categorie");
                        $stmt->execute();
                        $cats = $stmt->fetchAll();
                        foreach($cats as $cat) 
                        {   
                            if ($cat['date_pub']!=null && $cat['date_pub'] <= date("Y-m-d")) {
                            ?>
							<a class="stext-106 cl6 hov1 bor3 trans-04 m-r-32 m-tb-5 <?php echo (isset($_GET['id']) && $_GET['id']==$cat['id_cat']) ? "how-active1" : "" ; ?>" href="./produit.php?id=<?php echo $cat['id_cat'];?>">
							<?php echo $cat['label'];?>
							</a>
                    <?php  }}?>
				</div>
			</div>

			<div class="row isotope-grid">

				<?php 
				include_once('../connection.php');
				if (isset($_GET['id'])) {
					$id=$_GET['id'];
					$sql="SELECT * FROM produit WHERE id_cat=$id";
				}else {
					$sql="SELECT * FROM produit";
				}
				$stmt = $conn->prepare($sql);
				$stmt->execute();
				$prods = $stmt->fetchAll();
				foreach($prods as $prod) 
				{  ?>

					<div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item men">
						<!-- Block2 -->
						<div class="block2">
							<div class="block2-pic hov-img0">
								<img src="./images/produit/<?php echo $prod['image1'];?>" alt="IMG-PRODUCT">
							</div>

							<div class="block2-txt flex-w flex-t p-t-14">
								<div class="block2-txt-child1 flex-col-l ">
									<a href="produit-detail.php?id=<?php echo $prod['id_prod'];?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
										<?php echo $prod['nom'];?>
									</a>

									<span class="stext-105 cl3">
									<?php echo $prod['prix'];?> MAD
									</span>
									<?php if ($prod['comp_prix']!=0) {?>
											<span class="stext-109 cl3 ">
											<s><?php echo $prod['comp_prix'];?> MAD</s>
											</span>
									<?php	} ?>
									
								</div>
							</div>
						</div>
					</div>

				<?php  }?>
			</div>
		</div>
	</div>
		

	<?php require_once './autres/footer.php'; ?>

	<!-- Back to top -->
	<div class="btn-back-to-top" id="myBtn">
		<span class="symbol-btn-back-to-top">
			<i class="zmdi zmdi-chevron-up"></i>
		</span>
	</div>

	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>

	<script src="vendor/animsition/js/animsition.min.js"></script>

	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>

	<script src="vendor/select2/select2.min.js"></script>

	<script src="vendor/daterangepicker/moment.min.js"></script>
	<script src="vendor/daterangepicker/daterangepicker.js"></script>

	<script src="vendor/slick/slick.min.js"></script>
	<script src="js/slick-custom.js"></script>

<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>

<script src="vendor/isotope/isotope.pkgd.min.js"></script>


<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>

<script src="js/main.js"></script>

</body>
</html>