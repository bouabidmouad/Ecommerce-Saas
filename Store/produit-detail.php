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
				<?php $file=basename(__FILE__, '.php').".php?id=".$_GET['id']; 
				require_once './autres/panier/affpanier.php'; ?>
			</div>
		</div>
	</div>
	<?php 
		include_once('../connection.php');
		if (isset($_GET['id'])) {
			$id=$_GET['id'];
			$sql="SELECT * FROM produit p ,categorie c WHERE p.id_cat=c.id_cat AND p.id_prod=$id";
		}
		$stmt = $conn->prepare($sql);
		$stmt->execute();
		$prods = $stmt->fetchAll();
		foreach($prods as $prod) {  ?>

	<!-- breadcrumb -->
	<div class="container">
		<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
			<a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
				Accueil
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<a href="produit.php,id=<?php echo $prod['id_cat'];?>" class="stext-109 cl8 hov-cl1 trans-04">
				<?php echo $prod['label'];?>
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>
		</div>
	</div>
		

	<!-- Product Detail -->
	<section class="sec-product-detail bg0 p-t-65 p-b-60">
		<div class="container">
			<div class="row">
				<div class="col-md-6 col-lg-7 p-b-30">
					<div class="p-l-25 p-r-30 p-lr-0-lg">
						<div class="wrap-slick3 flex-sb flex-w">
							<div class="wrap-slick3-dots"></div>
							<div class="wrap-slick3-arrows flex-sb-m flex-w"></div>

							<div class="slick3 gallery-lb">
								<div class="item-slick3" data-thumb="./images/produit/<?php echo $prod['image1'];?>">
									<div class="wrap-pic-w pos-relative">
										<img src="./images/produit/<?php echo $prod['image1'];?>" alt="IMG-PRODUCT">
									</div>
								</div>

								<div class="item-slick3" data-thumb="./images/produit/<?php echo $prod['image2'];?>">
									<div class="wrap-pic-w pos-relative">
										<img src="./images/produit/<?php echo $prod['image2'];?>" alt="IMG-PRODUCT">
									</div>
								</div>

								<div class="item-slick3" data-thumb="./images/produit/<?php echo $prod['image3'];?>">
									<div class="wrap-pic-w pos-relative">
										<img src="./images/produit/<?php echo $prod['image3'];?>" alt="IMG-PRODUCT">
									</div>
								</div>
								<div class="item-slick3" data-thumb="./images/produit/<?php echo $prod['image4'];?>">
									<div class="wrap-pic-w pos-relative">
										<img src="./images/produit/<?php echo $prod['image4'];?>" alt="IMG-PRODUCT">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
					
				<div class="col-md-6 col-lg-5 p-b-30">
					<div class="p-r-50 p-t-5 p-lr-0-lg">
						<h4 class="mtext-105 cl2 js-name-detail p-b-14">
						<?php echo $prod['nom'];?>
						</h4>

						<span class="mtext-106 cl2">
						<?php echo $prod['prix'];?> MAD
						</span><br>
						<?php if ($prod['comp_prix']!=0) {?>
							<span class="stext-109 cl3 ">
							<s><?php echo $prod['comp_prix'];?> MAD</s>
							</span>
						<?php	} ?>
						
						
						<div class="p-t-33">
							<div class="flex-w flex-r-m p-b-10">
								<div class="size-204 flex-w flex-m respon6-next">
									<form action="./autres/panier/ajtpanier.php" method="post">
										<input type="hidden" name="id_prod" value="<?php echo $prod['id_prod'];?>">
										<button type="submit" name="ajouter" class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail">
											Ajouter au panier
										</button>
									</form>
								</div>
							</div>	
						</div>
					</div>
				</div>
			</div>

			<div class="bor10 m-t-50 p-t-43 p-b-40">
				<!-- Tab01 -->
				<div class="tab01">
					<!-- Nav tabs -->
					<ul class="nav nav-tabs" role="tablist">
						<li class="nav-item p-b-10">
							<a class="nav-link active" data-toggle="tab" href="#description" role="tab">Description</a>
						</li>
					</ul>

					<!-- Tab panes -->
					<div class="tab-content p-t-43">
						<!-- - -->
						<div class="tab-pane fade show active" id="description" role="tabpanel">
							<div class="how-pos2 p-lr-15-md">
								<p class="stext-102 cl6">
								<?php echo $prod[2];?>
								</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php  }?>

	<!-- Related Products -->
	<section class="sec-relate-product bg0 p-t-45 p-b-105">
		<div class="container">
			<div class="p-b-45">
				<h3 class="ltext-106 cl5 txt-center">
					Autre Produits
				</h3>
			</div>

			<!-- Slide2 -->
			<div class="wrap-slick2">
				<div class="slick2">
					<?php
					$stmt1 = $conn->prepare("SELECT * FROM produit WHERE id_prod!=$id");
					$stmt1->execute();
					$allprods = $stmt1->fetchAll();
					foreach($allprods as $prd) {
					?>
					<div class="item-slick2 p-l-15 p-r-15 p-t-15 p-b-15">
						<!-- Block2 -->
						<div class="block2">
							<div class="block2-pic hov-img0">
								<img src="./images/produit/<?php echo $prd['image1'];?>" alt="IMG-PRODUCT">
							</div>

							<div class="block2-txt flex-w flex-t p-t-14">
								<div class="block2-txt-child1 flex-col-l ">
									<a href="produit-detail.php?id=<?php echo $prd['id_prod'];?>" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
									<?php echo $prd['nom'];?>
									</a>

									<span class="stext-105 cl3">
										<?php echo $prd['prix'];?> MAD
									</span>
									<?php if ($prd['comp_prix']!=0) {?>
										<span class="stext-109 cl3 ">
										<s><?php echo $prd['comp_prix'];?> MAD</s>
										</span>
									<?php } ?>
								</div>
							</div>
						</div>
					</div>
					<?php } ?>
				</div>
			</div>
		</div>
	</section>
		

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
	<script>
		$(".js-select2").each(function(){
			$(this).select2({
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
	</script>

<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>

<script src="vendor/isotope/isotope.pkgd.min.js"></script>


<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>

<script src="js/main.js"></script>

</body>
</html>