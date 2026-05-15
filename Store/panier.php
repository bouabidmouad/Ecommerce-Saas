<?php 
	require_once './autres/getinfo.php';
	require_once '../fonction.php';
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
	<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
      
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
				<?php $file=basename(__FILE__, '.php').".php";
				require_once './autres/panier/affpanier.php'; ?>
			</div>
		</div>
	</div>


	<!-- breadcrumb -->
	<div class="container">
		<div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
			<a href="index.php" class="stext-109 cl8 hov-cl1 trans-04">
				Accueil
				<i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
			</a>

			<span class="stext-109 cl4">
				Panier
			</span>
		</div>
	</div>
		

	<!-- Shoping Cart -->
		<div class="container">
			<div class="row">
				<div class="col-lg-10 col-xl-7 m-lr-auto m-b-50">
					<div class="m-l-25 m-r--38 m-lr-0-xl">
						<div class="wrap-table-shopping-cart">
							<table class="table-shopping-cart">
								<tr class="table_head">
									<th class="column-1">Produit</th>
									<th class="column-2"></th>
									<th class="column-3">Prix</th>
									<th class="column-4">Quantité</th>
									<th class="column-5">Total</th>
									<th class="column-6"></th>
								</tr>

					<form action="./autres/panier/valider.php" method="post">		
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
								<tr class="table_row">
									<td class="column-1">
										<div class="how-itemcart1">
											<img src="./images/produit/<?php echo $prod['image1'];?>" alt="IMG">
										</div>
									</td>
									<td class="column-2"><?php echo $prod['nom'];?></td>
									<td class="column-3"><input class="prix" type="hidden" value="<?php echo $prod['prix'];?>" name="p<?php echo $prod['id_prod'];?>">
										<?php echo $prod['prix'];?> MAD</td>
									<td class="column-4">
										<input type="number" class="qte mtext-104 cl3 txt-center" style="width:50px;" name="q<?php echo $prod['id_prod'];?>" value="1" min="1" onchange="ptotal()">
									</td>
									<td class="column-5 pt">
										<?php echo $prod['prix'];?> MAD
									</td>
									<td class="column-6">
										<div class="col col-3 header-cart-item-txt p-t-8">
												<input type="hidden" name="file" value="<?php echo $file;?>">
												<input type="hidden" name="id_prod" value="<?php echo $prod['id_prod'];?>">
												<button type="button" name="supp"  onclick="supp(this)" value="<?php echo $prod['id_prod']." ".$file;?>"><i class="zmdi zmdi-close"></i></button>
										</div>
									</td>
								</tr>
								<?php	}
        						}	}?>
							</table>
						</div>
			
						<div class="flex-w flex-sb-m bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm">
							<div class="flex-w flex-m m-r-20 m-tb-5">
								<input class="stext-104 cl2 plh4 size-117 bor13 p-lr-20 m-r-10 m-tb-5" type="text" name="coupon" placeholder="Entrez votre coupon" id="coupon">
									
								<div class="flex-c-m stext-101 cl2 size-118 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-5" id="appliquer">
									Appliquer Coupon
								</div>
							</div>
						</div>

						<div class="flex-w flex-sb-m bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm">

						<h4 class="mtext-109 cl2 p-b-30">
							Information du client
						</h4>

						<div class="size-209 p-r-18 p-r-0-sm w-full-ssm col col-12">
							
							<div class="row">
								<div class="bor8 bg0 m-b-12 col-5 m-r-12">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="text" name="nom" placeholder="Nom" required>
								</div>
								<div class="bor8 bg0 m-b-12 col-6">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="text" name="prenom" placeholder="Prenom" required>
								</div>
								<div class="bor8 bg0 m-b-12 col-5 m-r-12">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="text" name="telepone" placeholder="Téléphone" required>
								</div>
								<div class="bor8 bg0 m-b-12 col-6">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="email" name="email" placeholder="Email" required>
								</div>
								<div class="bor8 bg0 m-b-12 col-7 m-r-12">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="text" name="adresse" placeholder="Adresse" required>
								</div>
								<div class="bor8 bg0 m-b-12 col-4">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="text" name="cp" placeholder="Code Postal" required >
								</div>
								<div class="bor8 bg0 m-b-12 col-5 m-r-12">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="text" name="ville" placeholder="Ville" required>
								</div>
								<div class="bor8 bg0 m-b-12 col-6">
									<input class="stext-111 cl8 plh3 size-111 p-lr-15" type="text" name="pays" placeholder="Pays" required>
								</div>
							</div>		
							
						</div>
						</div>
					</div>
				</div>

				<div class="col-sm-10 col-lg-7 col-xl-5 m-lr-auto m-b-50">
					<div class="bor10 p-lr-40 p-t-30 p-b-40 m-l-63 m-r-40 m-lr-0-xl p-lr-15-sm">
						<h4 class="mtext-109 cl2 p-b-30">
							Totaux du panier
						</h4>

						<div class="flex-w flex-t bor12 p-b-13">
							<div class="size-208">
								<span class="stext-110 cl2">
									Sous-total:
								</span>
							</div>

							<div class="size-209">
								<span class="mtext-110 cl2">
									<h5 class="sous"><?php echo $total;?> MAD</h5>
								</span>
							</div>
						</div>

						<div class="flex-w flex-t bor12 p-t-15 p-b-13">
							<div class="size-208 w-full-ssm col col-12">
								<span class="stext-110 ">
									Mode de livraison
								</span>
								
							</div>

							<div class="size-209 p-r-18 p-r-0-sm w-full-ssm col col-12">
								
								<div class="">
									<div class="rs1-select2 rs2-select2 bor8 bg0 m-b-12 m-t-9">
										<select class="js-select2" name="typeliv" id="typeliv">
											<option selected disabled>Choisissez un mode</option>
											<?php  remplir_liv("SELECT * FROM type_livraison");?>
										</select>
										<div class="dropDownSelect2"></div>
									</div>
								</div>		
								
							</div>
						</div>
						<div class="flex-w flex-t bor12 p-t-15 p-b-50">
							<div class="size-208 w-full-ssm col col-12">
								<span class="stext-110 ">
									Mode de payement
								</span>
								
							</div>

							<div class="size-109 p-r-18 p-r-0-sm w-full-ssm col col-12">
							<?php 
								$stmt = $conn->prepare("SELECT * FROM payement_info WHERE id_info=1 ");
								$stmt->execute();
								$ps = $stmt->fetchAll();
								foreach($ps as $p) 
								{   $cod=$p['cod'];
									$paypal=$p['paypal'];
									$stripe=$p['stripe'];
								}

								if ($cod==1) { ?>

									<div class="row">
										<input type="radio" name="pay" id="cod" class="m-r-5" onclick="chek()" value="cod">
										<label for="cod" class="m-t-5">Paiement à la livraison(COD)</label>
									</div>

								<?php } if($paypal==1) {?>

									<div class="row">
										<input type="radio" name="pay" id="pp" class="m-r-5" onclick="chek()" value="PayPal">
										<label for="pp" class="m-t-5">PayPal</label>
									</div>

								<?php }if($stripe==1){?>

									<div class="row">
										<input type="radio" name="pay" id="st" class="m-r-5" onclick="chek()" value="Stripe">
										<label for="st" class="m-t-5">Stripe</label>
									</div>

								<?php } ?>
										
								
								
							</div>
						</div>

						<div class="flex-w flex-t p-t-27 p-b-33">
							<div class="size-208">
								<span class="mtext-101 cl2">
									Total:
								</span>
							</div>

							<div class="size-209 p-t-1">
								<span class="mtext-110 cl2 total">
									<?php echo $total;?> MAD
									
								</span><input id="total" type="hidden" name="total" value="<?php echo $total;?>">
							</div>
						</div>
						<button type="submit" class="flex-c-m stext-101 cl0 size-116 bg3 bor14 hov-btn3 p-lr-15 trans-04 pointer valider" name="valider">
							Valider
						</button>
			</form>
					</div>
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
	<?php if (isset($_SESSION['succes'])) {?>
		<script>alert('<?php echo $_SESSION['succes'];?>')</script>
	<?php } ?>
	<script>
		var subtotal=0;
		var prix=document.getElementsByClassName('prix');
		var qte=document.getElementsByClassName('qte');
		var pt=document.getElementsByClassName('pt');
		var sous=document.getElementsByClassName('sous');
		var total=document.getElementsByClassName('total');
		var t=document.getElementById('total');

		function ptotal() {
			subtotal=0;
			for (let i = 0; i < prix.length; i++) {
				pt[i].innerText = (prix[i].value)*(qte[i].value)+" MAD";

				subtotal+=(prix[i].value)*(qte[i].value);
			}
			
			sous[0].innerText=subtotal+" MAD";
			total[0].innerText=subtotal+" MAD";
			t.value=subtotal;
		};
		function chek(){
		checked = $('input[type="radio"]').is(':checked');
		if (!checked) {
			$(".valider").attr("disabled", "disabled");
		} else {
			$(".valider").removeAttr("disabled");
		}

		};
		function supp(btn) {
			var supp=btn.value;
			var s=supp.split(" ");
			var file=s[1];
			var id_prod=s[0];
			$.ajax({
			url: "./autres/panier/suppanier.php",
			type: "POST",
			data: {
			id_prod: id_prod,
			file: file,
			supp: supp
			},
			success: function(result){
				location.reload();
			}
			});
		};
		$(document).ready(function(){
			$(".valider").attr("disabled", "disabled");
			$("#typeliv").change(function(){
			var id_liv = this.value;
			$.ajax({
			url: "./autres/panier/calctotal.php",
			type: "POST",
			data: {
			id_liv: id_liv
			},
			success: function(result){
				var t=parseFloat($("#total").val())+parseFloat(result);     
				$(".total").html(t+" MAD");
				$("#total").val(t);
				
			}
			});   
			 
			});
			
			$("#appliquer").click(function(){
			var coupon = $("#coupon").val();
			$.ajax({
			url: "./autres/panier/calctotal.php",
			type: "POST",
			data: {
			coupon: coupon
			},
			success: function(result){
				
				
				if (result=="Ce coupon est expiré" || result=="Aucun coupon trouvé avec ce code" || result=="Ce coupon est désactivé") {
					alert(result);
				} else {
					var st=parseFloat($("#total").val());
					var res=result.split(";");
					if (res[0]=="Pourcentage") {
						var t=st-(st*parseFloat(res[1]))/100;
					} else {
						var t=st-parseFloat(res[1]);
					}
					     
					$(".total").html(t+" MAD");
					$("#total").val(t);
					$("#coupon").prop("readonly", true);
					$("#appliquer").prop("hidden", true);
				}
			}
			});    
			});
		});	 

		
	</script>
	<script src="vendor/jquery/jquery-3.2.1.min.js"></script>
	<script src="vendor/animsition/js/animsition.min.js"></script>
	<script src="vendor/bootstrap/js/popper.js"></script>
	<script src="vendor/bootstrap/js/bootstrap.min.js"></script>
	<script src="vendor/select2/select2.min.js"></script>
	<script>
		$(".js-select2").each(function(){
			$(this).select2({
				minimumResultsForSearch: 20,
				dropdownParent: $(this).next('.dropDownSelect2')
			});
		})
	</script>
	<script src="vendor/MagnificPopup/jquery.magnific-popup.min.js"></script>
	<script src="vendor/perfect-scrollbar/perfect-scrollbar.min.js"></script>
	<script src="js/main.js"></script>

</body>
</html>