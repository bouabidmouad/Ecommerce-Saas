<?php 
session_start();
if(!isset($_SESSION['nom'])){
    header("Location:./auth-sign-in.php");
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr" data-scompiler-id="0">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="format-detection" content="telephone=no" />
        <title>Paramètres</title>
        <!-- icon 
        <link rel="icon" type="image/png" href="images/favicon.png" />-->
        <!-- fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900,900i" />
        <!-- css -->
        <link rel="stylesheet" href="vendor/bootstrap/css/bootstrap.ltr.css" />
        <link rel="stylesheet" href="vendor/highlight.js/styles/github.css" />
        <link rel="stylesheet" href="vendor/simplebar/simplebar.min.css" />
        <link rel="stylesheet" href="vendor/quill/quill.snow.css" />
        <link rel="stylesheet" href="vendor/air-datepicker/css/datepicker.min.css" />
        <link rel="stylesheet" href="vendor/select2/css/select2.min.css" />
        <link rel="stylesheet" href="vendor/datatables/css/dataTables.bootstrap5.min.css" />
        <link rel="stylesheet" href="vendor/nouislider/nouislider.min.css" />
        <link rel="stylesheet" href="vendor/fullcalendar/main.min.css" />
        <link rel="stylesheet" href="css/style.css" />
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    </head>
    <body>
        <!-- sa-app -->
        <div class="sa-app sa-app--desktop-sidebar-shown sa-app--mobile-sidebar-hidden sa-app--toolbar-fixed">
            <!-- sa-app__sidebar -->
            <div class="sa-app__sidebar">
                <div class="sa-sidebar">
                    <div class="sa-sidebar__header" style="background-color:#3D464D;" >
                        <a class="sa-sidebar__logo" href="index.php">
                            <!-- logo -->
                            <div class="sa-sidebar-logo">
                                <svg xmlns="http://www.w3.org/2000/svg" width="120px" height="20px">
                                    <path
                                        d="M118.5,20h-1.1c-0.6,0-1.2-0.4-1.4-1l-1.5-4h-6.1l-1.5,4c-0.2,0.6-0.8,1-1.4,1h-1.1c-1,0-1.8-1-1.4-2l1.1-3l1.5-4l3.6-10c0.2-0.6,0.8-1,1.4-1h1.6c0.6,0,1.2,0.4,1.4,1l3.6,10l1.5,4l1.1,3C120.3,19,119.5,20,118.5,20z M111.5,6.6l-1.6,4.4h3.2L111.5,6.6z M99.5,20h-1.4c-0.4,0-0.7-0.2-0.9-0.5L94,14l-2,3.5v1c0,0.8-0.7,1.5-1.5,1.5h-1c-0.8,0-1.5-0.7-1.5-1.5v-17C88,0.7,88.7,0,89.5,0h1C91.3,0,92,0.7,92,1.5v8L94,6l3.2-5.5C97.4,0.2,97.7,0,98.1,0h1.4c1.2,0,1.9,1.3,1.3,2.3L96.3,10l4.5,7.8C101.4,18.8,100.7,20,99.5,20z M80.3,11.8L80,12.3v6.2c0,0.8-0.7,1.5-1.5,1.5h-1c-0.8,0-1.5-0.7-1.5-1.5v-6.2l-0.3-0.5l-5.5-9.5c-0.6-1,0.2-2.3,1.3-2.3h1.4c0.4,0,0.7,0.2,0.9,0.5L76,4.3l2,3.5l2-3.5l2.2-3.8C82.4,0.2,82.7,0,83.1,0h1.4c1.2,0,1.9,1.3,1.3,2.3L80.3,11.8z M60,20c-5.5,0-10-4.5-10-10S54.5,0,60,0s10,4.5,10,10S65.5,20,60,20z M60,4c-3.3,0-6,2.7-6,6s2.7,6,6,6s6-2.7,6-6S63.3,4,60,4z M47.8,17.8c0.6,1-0.2,2.3-1.3,2.3h-2L41,14h-4v4.5c0,0.8-0.7,1.5-1.5,1.5h-1c-0.8,0-1.5-0.7-1.5-1.5v-17C33,0.7,33.7,0,34.5,0H41c0.3,0,0.7,0,1,0.1c3.4,0.5,6,3.4,6,6.9c0,2.4-1.2,4.5-3.1,5.8L47.8,17.8z M42,4.2C41.7,4.1,41.3,4,41,4h-3c-0.6,0-1,0.4-1,1v4c0,0.6,0.4,1,1,1h3c0.3,0,0.7-0.1,1-0.2c0.3-0.1,0.6-0.3,0.9-0.5C43.6,8.8,44,7.9,44,7C44,5.7,43.2,4.6,42,4.2z M29.5,4H25v14.5c0,0.8-0.7,1.5-1.5,1.5h-1c-0.8,0-1.5-0.7-1.5-1.5V4h-4.5C15.7,4,15,3.3,15,2.5v-1C15,0.7,15.7,0,16.5,0h13C30.3,0,31,0.7,31,1.5v1C31,3.3,30.3,4,29.5,4z M6.5,20c-2.8,0-5.5-1.7-6.4-4c-0.4-1,0.3-2,1.3-2h1c0.5,0,0.9,0.3,1.2,0.7c0.2,0.3,0.4,0.6,0.8,0.8C4.9,15.8,5.8,16,6.5,16c1.5,0,2.8-0.9,2.8-2c0-0.7-0.5-1.3-1.2-1.6C7.4,12,7,11,7.4,10.3l0.4-0.9c0.4-0.7,1.2-1,1.8-0.6c0.6,0.3,1.2,0.7,1.6,1.2c1,1.1,1.7,2.5,1.7,4C13,17.3,10.1,20,6.5,20z M11.6,6h-1c-0.5,0-0.9-0.3-1.2-0.7C9.2,4.9,8.9,4.7,8.6,4.5C8.1,4.2,7.2,4,6.5,4C5,4,3.7,4.9,3.7,6c0,0.7,0.5,1.3,1.2,1.6C5.6,8,6,9,5.6,9.7l-0.4,0.9c-0.4,0.7-1.2,1-1.8,0.6c-0.6-0.3-1.2-0.7-1.6-1.2C0.6,8.9,0,7.5,0,6c0-3.3,2.9-6,6.5-6c2.8,0,5.5,1.7,6.4,4C13.3,4.9,12.6,6,11.6,6z"
                                    ></path>
                                </svg>
                                <div class="sa-sidebar-logo__caption">Admin</div>
                            </div>
                            <!-- logo / end -->
                        </a>
                    </div>
                    <div class="sa-sidebar__body" data-simplebar="">
                        <ul class="sa-nav sa-nav--sidebar" data-sa-collapse="">
                            <li class="sa-nav__section">
                                <div class="sa-nav__section-title"><span>Application</span></div>
                                <ul class="sa-nav__menu sa-nav__menu--root">
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon">
                                        <a href="index.php" class="sa-nav__link">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                        d="M8,13.1c-4.4,0-8,3.4-8-3C0,5.6,3.6,2,8,2s8,3.6,8,8.1C16,16.5,12.4,13.1,8,13.1zM8,4c-3.3,0-6,2.7-6,6c0,4,2.4,0.9,5,0.2C7,9.9,7.1,9.5,7.4,9.2l3-2.3c0.4-0.3,1-0.2,1.3,0.3c0.3,0.5,0.2,1.1-0.2,1.4l-2.2,1.7c2.5,0.9,4.8,3.6,4.8-0.2C14,6.7,11.3,4,8,4z"
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Tableaux de bord</span>
                                        </a>
                                    </li>
                                    
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon" data-sa-collapse-item="sa-nav__menu-item--open">
                                        <a href="" class="sa-nav__link" data-sa-collapse-trigger="">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                    class="fas fa-cube" 
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Produits</span>
                                            <span class="sa-nav__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="9" viewBox="0 0 6 9" fill="currentColor">
                                                    <path
                                                        d="M5.605,0.213 C6.007,0.613 6.107,1.212 5.706,1.612 L2.696,4.511 L5.706,7.409 C6.107,7.809 6.107,8.509 5.605,8.808 C5.204,9.108 4.702,9.108 4.301,8.709 L-0.013,4.511 L4.401,0.313 C4.702,-0.087 5.304,-0.087 5.605,0.213 Z"
                                                    ></path>
                                                </svg>
                                            </span>
                                        </a>
                                        <ul class="sa-nav__menu sa-nav__menu--sub" data-sa-collapse-content="">
                                            <li class="sa-nav__menu-item">
                                                <a href="app-products-list.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Tous les produits</span>
                                                </a>
                                            </li>
                                            <li class="sa-nav__menu-item">
                                                <a href="app-product.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Nouveau Produit</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon" data-sa-collapse-item="sa-nav__menu-item--open">
                                        <a href="" class="sa-nav__link" data-sa-collapse-trigger="">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                        d="M8,6C4.7,6,2,4.7,2,3s2.7-3,6-3s6,1.3,6,3S11.3,6,8,6z M2,5L2,5L2,5C2,5,2,5,2,5z M8,8c3.3,0,6-1.3,6-3v3c0,1.7-2.7,3-6,3S2,9.7,2,8V5C2,6.7,4.7,8,8,8z M14,5L14,5C14,5,14,5,14,5L14,5z M2,10L2,10L2,10C2,10,2,10,2,10z M8,13c3.3,0,6-1.3,6-3v3c0,1.7-2.7,3-6,3s-6-1.3-6-3v-3C2,11.7,4.7,13,8,13z M14,10L14,10C14,10,14,10,14,10L14,10z"
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Catégories</span>
                                            <span class="sa-nav__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="9" viewBox="0 0 6 9" fill="currentColor">
                                                    <path
                                                        d="M5.605,0.213 C6.007,0.613 6.107,1.212 5.706,1.612 L2.696,4.511 L5.706,7.409 C6.107,7.809 6.107,8.509 5.605,8.808 C5.204,9.108 4.702,9.108 4.301,8.709 L-0.013,4.511 L4.401,0.313 C4.702,-0.087 5.304,-0.087 5.605,0.213 Z"
                                                    ></path>
                                                </svg>
                                            </span>
                                        </a>
                                        <ul class="sa-nav__menu sa-nav__menu--sub" data-sa-collapse-content="">
                                            <li class="sa-nav__menu-item">
                                                <a href="app-categories-list.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Toutes les catégories</span>
                                                </a>
                                            </li>
                                            <li class="sa-nav__menu-item">
                                                <a href="app-category.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Nouvelle catégorie</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon" data-sa-collapse-item="sa-nav__menu-item--open">
                                        <a href="" class="sa-nav__link" data-sa-collapse-trigger="">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                        d="M8,10c-3.3,0-6,2.7-6,6H0c0-3.2,1.9-6,4.7-7.3C3.7,7.8,3,6.5,3,5c0-2.8,2.2-5,5-5s5,2.2,5,5c0,1.5-0.7,2.8-1.7,3.7c2.8,1.3,4.7,4,4.7,7.3h-2C14,12.7,11.3,10,8,10z M8,2C6.3,2,5,3.3,5,5s1.3,3,3,3s3-1.3,3-3S9.7,2,8,2z"
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Clients</span>
                                            <span class="sa-nav__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="9" viewBox="0 0 6 9" fill="currentColor">
                                                    <path
                                                        d="M5.605,0.213 C6.007,0.613 6.107,1.212 5.706,1.612 L2.696,4.511 L5.706,7.409 C6.107,7.809 6.107,8.509 5.605,8.808 C5.204,9.108 4.702,9.108 4.301,8.709 L-0.013,4.511 L4.401,0.313 C4.702,-0.087 5.304,-0.087 5.605,0.213 Z"
                                                    ></path>
                                                </svg>
                                            </span>
                                        </a>
                                        <ul class="sa-nav__menu sa-nav__menu--sub" data-sa-collapse-content="">
                                            <li class="sa-nav__menu-item">
                                                <a href="app-customers-list.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Tous les clients</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon" data-sa-collapse-item="sa-nav__menu-item--open">
                                        <a href="" class="sa-nav__link" data-sa-collapse-trigger="">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                        d="M14.2,10.3c-0.1,0.4-0.5,0.7-0.9,0.7H4.8c-0.5,0-0.9-0.3-1-0.8L2.2,4C2.1,3.4,1.6,3,1,3H0.4C0.2,3,0,2.8,0,2.6V1.4C0,1.2,0.2,1,0.4,1h1.4c1,0,1.9,0.7,2.1,1.7l1.5,6.1C5.5,8.9,5.7,9,5.8,9h6.5c0.1,0,0.2-0.1,0.3-0.2l1.1-3.4C13.8,5.2,13.7,5,13.5,5H7.4C7.2,5,7,4.8,7,4.6V3.4C7,3.2,7.2,3,7.4,3H15c0.6,0,1,0.4,1,1v1L14.2,10.3z M4.5,13C5.3,13,6,13.7,6,14.5C6,15.3,5.3,16,4.5,16S3,15.3,3,14.5C3,13.7,3.7,13,4.5,13z M11.5,13c0.8,0,1.5,0.7,1.5,1.5c0,0.8-0.7,1.5-1.5,1.5S10,15.3,10,14.5C10,13.7,10.7,13,11.5,13z"
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Commandes</span>
                                            <span class="sa-nav__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="9" viewBox="0 0 6 9" fill="currentColor">
                                                    <path
                                                        d="M5.605,0.213 C6.007,0.613 6.107,1.212 5.706,1.612 L2.696,4.511 L5.706,7.409 C6.107,7.809 6.107,8.509 5.605,8.808 C5.204,9.108 4.702,9.108 4.301,8.709 L-0.013,4.511 L4.401,0.313 C4.702,-0.087 5.304,-0.087 5.605,0.213 Z"
                                                    ></path>
                                                </svg>
                                            </span>
                                        </a>
                                        <ul class="sa-nav__menu sa-nav__menu--sub" data-sa-collapse-content="">
                                            <li class="sa-nav__menu-item">
                                                <a href="app-orders-list.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Toutes les commandes</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon" data-sa-collapse-item="sa-nav__menu-item--open">
                                        <a href="" class="sa-nav__link" data-sa-collapse-trigger="">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                        d="M11.5,3C12.9,3,14,4.1,14,5.5c0,2.7-4.3,6.4-6,7.4c-1.7-1-6-4.7-6-7.4C2,4.1,3.1,3,4.5,3C5.3,3,6,3.3,6.4,3.9L8,5.3l1.6-1.4C10,3.3,10.7,3,11.5,3 M11.5,1C10.1,1,8.8,1.6,8,2.7C7.2,1.6,5.9,1,4.5,1C2,1,0,3,0,5.5C0,10,7,15,8,15s8-5,8-9.5C16,3,14,1,11.5,1L11.5,1z"
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Coupons</span>
                                            <span class="sa-nav__arrow">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="6" height="9" viewBox="0 0 6 9" fill="currentColor">
                                                    <path
                                                        d="M5.605,0.213 C6.007,0.613 6.107,1.212 5.706,1.612 L2.696,4.511 L5.706,7.409 C6.107,7.809 6.107,8.509 5.605,8.808 C5.204,9.108 4.702,9.108 4.301,8.709 L-0.013,4.511 L4.401,0.313 C4.702,-0.087 5.304,-0.087 5.605,0.213 Z"
                                                    ></path>
                                                </svg>
                                            </span>
                                        </a>
                                        <ul class="sa-nav__menu sa-nav__menu--sub" data-sa-collapse-content="">
                                            <li class="sa-nav__menu-item">
                                                <a href="app-coupons-list.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Tous les coupons</span>
                                                </a>
                                            </li>
                                            <li class="sa-nav__menu-item">
                                                <a href="app-coupon.php" class="sa-nav__link">
                                                    <span class="sa-nav__menu-item-padding"></span>
                                                    <span class="sa-nav__title">Nouveau coupon</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon">
                                        <a href="app-inbox-list.php" class="sa-nav__link">
                                            <span class="sa-nav__icon"><i class="fas fa-envelope"></i></span>
                                            <span class="sa-nav__title">Messagerie</span>
                                        </a>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon">
                                        <a href="app-database.php" class="sa-nav__link">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path class="fas fa-cloud"> </path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Base de données</span>
                                        </a>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon sa-nav__menu-item--active">
                                        <a href="app-settings-toc.php" class="sa-nav__link">
                                            <span class="sa-nav__icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                                    <path
                                                        d="M14,6.8l-0.2,0.1C14,7.3,14,7.6,14,8c0,0.4,0,0.7-0.1,1.1L14,9.2c1,0.6,1.4,1.9,0.8,3c-0.5,0.9-1.6,1.2-2.5,0.7l-0.5-0.3c-0.6,0.5-1.2,0.8-1.9,1.1v0.8c0,0.9-0.7,1.6-1.6,1.6H7.6C6.7,16,6,15.3,6,14.4v-0.8c-0.7-0.2-1.3-0.6-1.9-1.1l-0.5,0.3c-0.9,0.5-2,0.2-2.5-0.7c-0.6-1-0.3-2.4,0.8-3l0.2-0.1C2,8.7,2,8.4,2,8c0-0.4,0-0.7,0.1-1.1L2,6.8c-1.1-0.6-1.4-2-0.8-3C1.7,3,2.8,2.7,3.6,3.2l0.5,0.3C4.7,3,5.3,2.6,6,2.4V1.6C6,0.7,6.7,0,7.6,0h0.8C9.3,0,10,0.7,10,1.6v0.8c0.7,0.2,1.3,0.6,1.9,1.1l0.5-0.3c0.9-0.5,2-0.2,2.5,0.7C15.4,4.9,15.1,6.2,14,6.8z M8,5.5C6.6,5.5,5.5,6.6,5.5,8s1.1,2.5,2.5,2.5s2.5-1.1,2.5-2.5S9.4,5.5,8,5.5z"
                                                    ></path>
                                                </svg>
                                            </span>
                                            <span class="sa-nav__title">Paramètres</span>
                                        </a>
                                    </li>
                                    <li class="sa-nav__menu-item sa-nav__menu-item--has-icon">
                                        <a href="./deconnexion/deconnexion.php" class="sa-nav__link">
                                            <span class="sa-nav__icon"><i class="fas fa-lock"></i></span>
                                            <span class="sa-nav__title">Déconnexion</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            
                        </ul>
                    </div>
                </div>
                <div class="sa-app__sidebar-shadow"></div>
                <div class="sa-app__sidebar-backdrop" data-sa-close-sidebar=""></div>
            </div>
            <!-- sa-app__sidebar / end -->
            <!-- sa-app__content -->
            <div class="sa-app__content">
                <!-- sa-app__toolbar -->
                <div class="sa-toolbar sa-toolbar--search-hidden sa-app__toolbar">
                    <div class="sa-toolbar__body">
                        <div class="sa-toolbar__item">
                            <button class="sa-toolbar__button" type="button" aria-label="Menu" data-sa-toggle-sidebar="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M1,11V9h18v2H1z M1,3h18v2H1V3z M15,17H1v-2h14V17z"></path>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="mx-auto"></div>

                        
                        <?php include_once './menu.php';?>
                    </div>
                    <div class="sa-toolbar__shadow"></div>
                </div>
                <!-- sa-app__toolbar / end -->
                <!-- sa-app__body -->
                <div id="top" class="sa-app__body">
                    <div class="mx-sm-2 px-2 px-sm-3 px-xxl-4 pb-6">
                        <div class="container container--max--xl">
                            <div class="py-5">
                                <div class="row g-4 align-items-center">
                                    <div class="col">
                                        <nav class="mb-2" aria-label="breadcrumb">
                                            <ol class="breadcrumb breadcrumb-sa-simple">
                                                <li class="breadcrumb-item"><a href="index.php">Tableaux de bord</a></li>
                                                <li class="breadcrumb-item active" aria-current="page">Paramètres</li>
                                            </ol>
                                        </nav>
                                        <h1 class="h3 m-0">Paramètres</h1>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-4">
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center">
                                        <a class="text-reset p-5 text-decoration-none sa-hover-area" data-bs-toggle="collapse" href="#collapseExample1" role="button" aria-expanded="false"
                                        aria-controls="collapseExample">
                                            <div class="fs-4 mb-4 text-muted opacity-50">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="1em"
                                                    height="1em"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    class="feather feather-users"
                                                >
                                                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                                    <circle cx="9" cy="7" r="4"></circle>
                                                    <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                                                </svg>
                                            </div>
                                            <h2 class="fs-6 fw-medium mb-3">Comptes</h2>
                                            <div class="text-muted fs-exact-14"></div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center">
                                        <a class="text-reset p-5 text-decoration-none sa-hover-area" data-bs-toggle="collapse" href="#collapseExample2" role="button" aria-expanded="false"
                                        aria-controls="collapseExample">
                                            <div class="fs-4 mb-4 text-muted opacity-50">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" fill="currentColor" viewBox="0 0 16 16">
                                                    <path d="M8 4.754a3.246 3.246 0 1 0 0 6.492 3.246 3.246 0 0 0 0-6.492zM5.754 8a2.246 2.246 0 1 1 4.492 0 2.246 2.246 0 0 1-4.492 0z"/>
                                                    <path d="M9.796 1.343c-.527-1.79-3.065-1.79-3.592 0l-.094.319a.873.873 0 0 1-1.255.52l-.292-.16c-1.64-.892-3.433.902-2.54 2.541l.159.292a.873.873 0 0 1-.52 1.255l-.319.094c-1.79.527-1.79 3.065 0 3.592l.319.094a.873.873 0 0 1 .52 1.255l-.16.292c-.892 1.64.901 3.434 2.541 2.54l.292-.159a.873.873 0 0 1 1.255.52l.094.319c.527 1.79 3.065 1.79 3.592 0l.094-.319a.873.873 0 0 1 1.255-.52l.292.16c1.64.893 3.434-.902 2.54-2.541l-.159-.292a.873.873 0 0 1 .52-1.255l.319-.094c1.79-.527 1.79-3.065 0-3.592l-.319-.094a.873.873 0 0 1-.52-1.255l.16-.292c.893-1.64-.902-3.433-2.541-2.54l-.292.159a.873.873 0 0 1-1.255-.52l-.094-.319zm-2.633.283c.246-.835 1.428-.835 1.674 0l.094.319a1.873 1.873 0 0 0 2.693 1.115l.291-.16c.764-.415 1.6.42 1.184 1.185l-.159.292a1.873 1.873 0 0 0 1.116 2.692l.318.094c.835.246.835 1.428 0 1.674l-.319.094a1.873 1.873 0 0 0-1.115 2.693l.16.291c.415.764-.42 1.6-1.185 1.184l-.291-.159a1.873 1.873 0 0 0-2.693 1.116l-.094.318c-.246.835-1.428.835-1.674 0l-.094-.319a1.873 1.873 0 0 0-2.692-1.115l-.292.16c-.764.415-1.6-.42-1.184-1.185l.159-.291A1.873 1.873 0 0 0 1.945 8.93l-.319-.094c-.835-.246-.835-1.428 0-1.674l.319-.094A1.873 1.873 0 0 0 3.06 4.377l-.16-.292c-.415-.764.42-1.6 1.185-1.184l.292.159a1.873 1.873 0 0 0 2.692-1.115l.094-.319z"/>
                                                </svg>
                                            </div>
                                            <h2 class="fs-6 fw-medium mb-3">Général</h2>
                                            <div class="text-muted fs-exact-14"></div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center ">
                                        <a class="text-reset p-5 text-decoration-none sa-hover-area" data-bs-toggle="collapse" href="#collapseExample3" role="button" aria-expanded="false"
                                        aria-controls="collapseExample">
                                            <div class="fs-4 mb-4 text-muted opacity-50">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="1em"
                                                    height="1em"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    class="feather feather-truck "
                                                >
                                                    <rect x="1" y="3" width="15" height="13"></rect>
                                                    <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                                                    <circle cx="5.5" cy="18.5" r="2.5"></circle>
                                                    <circle cx="18.5" cy="18.5" r="2.5"></circle>
                                                </svg>
                                            </div>
                                            <h2 class="fs-6 fw-medium mb-3">Types de livraison</h2>
                                            <div class="text-muted fs-exact-14"></div>
                                        </a>
                                    </div>
                                </div>
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card text-center">
                                        <a class="text-reset p-5 text-decoration-none sa-hover-area" data-bs-toggle="collapse" href="#collapseExample4" role="button" aria-expanded="false"
                                        aria-controls="collapseExample">
                                            <div class="fs-4 mb-4 text-muted opacity-50">
                                                <svg
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    width="1em"
                                                    height="1em"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    stroke="currentColor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    class="feather feather-credit-card"
                                                >
                                                    <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                                    <line x1="1" y1="10" x2="23" y2="10"></line>
                                                </svg>
                                            </div>
                                            <h2 class="fs-6 fw-medium mb-3">Paiement</h2>
                                            <div class="text-muted fs-exact-14"></div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="sa-collapse">
                                <div class="sa-collapse__body" id="collapseExample1">
                                    <div class="sa-collapse__content">
                                        <div class="py-3"></div>
                                            <div class="card">
                                                <div class="card-header">
                                                    <ul class="nav nav-pills" role="tablist">
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link active" id="info-tab" data-bs-toggle="pill" data-bs-target="#info" type="button" role="tab" aria-controls="pills-home" aria-selected="true">
                                                                Information du compte
                                                            </button>
                                                        </li>
                                                        <li class="nav-item" role="presentation">
                                                            <button class="nav-link" id="cmpts-tab" data-bs-toggle="pill" data-bs-target="#cmpts" type="button" role="tab" aria-controls="pills-profile"
                                                            aria-selected="false">
                                                                Profile
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="card-body">
                                                    <div class="tab-content">
                                                        <div class="tab-pane fade show active" id="info" role="tabpanel"aria-labelledby="info-tab">
                                                            <div class="accordion" id="accordion-2">
                                                            <?php 
                                                                include_once('../connection.php');
                                                                $id_cmpt=$_SESSION['id'];
                                                                $stmt = $conn->prepare("SELECT * FROM compte WHERE id_cmpt=$id_cmpt");//session
                                                                $stmt->execute();
                                                                $cmpts = $stmt->fetchAll();
                                                                foreach($cmpts as $cmpt) 
                                                                {   
                                                            ?>
                                                                <div class="accordion-item card">
                                                                    <h2 class="accordion-header" id="accordion-2-item-0-header">
                                                                        <button
                                                                            class="accordion-button sa-hover-area"
                                                                            type="button"
                                                                            data-bs-toggle="collapse"
                                                                            data-bs-target="#profile"
                                                                            aria-expanded="true"
                                                                            aria-controls="accordion-2-item-0"
                                                                        >
                                                                            <span class="accordion-sa-icon"></span>Profile
                                                                        </button>
                                                                    </h2>
                                                                    <div
                                                                        id="profile"
                                                                        class="accordion-collapse collapse show"
                                                                        data-bs-parent="#accordion-2"
                                                                        aria-labelledby="accordion-2-item-0-header"
                                                                    >
                                                                        <div class="accordion-body">
                                                                            <form class="row g-4" action="./parametre/compte/modifprofile.php" method="POST">
                                                                                <div class="col-md-4">
                                                                                <input type="text" value="1" name="id_cmpt" hidden/><!--session-->
                                                                                    <label for="validationCustom01" class="form-label">Nom</label
                                                                                    ><input
                                                                                        type="text"
                                                                                        class="form-control"
                                                                                        id="validationCustom01"
                                                                                        value="<?php echo $cmpt['nom'];?>"
                                                                                        name="nom"
                                                                                    />
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <label for="validationCustom02" class="form-label">Prénom</label
                                                                                    ><input
                                                                                        type="text"
                                                                                        class="form-control"
                                                                                        id="validationCustom02"
                                                                                        value="<?php echo $cmpt['prenom'];?>"
                                                                                        name="prenom"
                                                                                    />
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <label for="validationCustomUsername" class="form-label">Téléphone</label>
                                                                                    <div class="input-group has-validation">
                                                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-phone-alt"></i></span
                                                                                        ><input
                                                                                            type="text"
                                                                                            class="form-control"
                                                                                            id="validationCustomUsername"
                                                                                            aria-describedby="inputGroupPrepend"
                                                                                            value="<?php echo $cmpt['telephone'];?>"
                                                                                            name="tele"
                                                                                        />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-6">
                                                                                    <label for="validationCustomUsername" class="form-label">Email</label>
                                                                                    <div class="input-group has-validation">
                                                                                        <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-at"></i></span
                                                                                        ><input
                                                                                            type="text"
                                                                                            class="form-control"
                                                                                            id="validationCustomUsername"
                                                                                            aria-describedby="inputGroupPrepend"
                                                                                            value="<?php echo $cmpt['email'];?>"
                                                                                            name="email"
                                                                                        />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-3">
                                                                                    <label for="validationCustom04" class="form-label">Pays</label
                                                                                    ><input type="text" class="form-control" value="<?php echo $cmpt['pays'];?>" name="pays"/>
                                                                                    
                                                                                </div>
                                                                                <div class="col-md-3">
                                                                                    <label for="validationCustom05" class="form-label">Ville</label
                                                                                    ><input type="text" class="form-control" value="<?php echo $cmpt['ville'];?>" name="ville"/>
                                                                                </div>
                                                                                <div class="col-md-5"></div>
                                                                                <div class="col-md-4">
                                                                                    <button class="btn btn-sa-pill btn-outline-dark" type="submit" name="enrg">Enregitrer</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <?php } ?>    
                                                                <div class="accordion-item card mt-4">
                                                                    <h2 class="accordion-header" id="accordion-2-item-1-header">
                                                                        <button
                                                                            class="accordion-button sa-hover-area collapsed"
                                                                            type="button"
                                                                            data-bs-toggle="collapse"
                                                                            data-bs-target="#mdp"
                                                                            aria-expanded="false"
                                                                            aria-controls="accordion-2-item-1"
                                                                        >
                                                                            <span class="accordion-sa-icon"></span>Réinitialiser le mot de passe
                                                                        </button>
                                                                    </h2>
                                                                    <div
                                                                        id="mdp"
                                                                        class="accordion-collapse collapse"
                                                                        data-bs-parent="#accordion-2"
                                                                        aria-labelledby="accordion-2-item-1-header"
                                                                    >
                                                                        <div class="accordion-body">
                                                                            <form class="row g-4" action="./parametre/compte/changemdp.php" method="POST">
                                                                                <div class="col-md-4">
                                                                                <input type="text" value="<?php echo $id_cmpt; ?>" name="id_cmpt" hidden/><!--session-->
                                                                                    <label for="validationCustom01" class="form-label">Mot de passe actuel</label
                                                                                    ><input
                                                                                        type="password"
                                                                                        class="form-control"
                                                                                        id="validationCustom01"
                                                                                        required
                                                                                        name="act_mdp"
                                                                                    />
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <label for="validationCustom02" class="form-label">Nouveau mot de passe</label
                                                                                    ><input
                                                                                        type="password"
                                                                                        class="form-control"
                                                                                        id="validationCustom02"
                                                                                        required=""
                                                                                        name="nouv_mdp"
                                                                                    />
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <label for="validationCustomUsername" class="form-label">Confirmer le nouveau mot de passe</label>
                                                                                    <div class="input-group has-validation">
                                                                                        <input
                                                                                            type="password"
                                                                                            class="form-control"
                                                                                            id="validationCustomUsername"
                                                                                            aria-describedby="inputGroupPrepend"
                                                                                            required=""
                                                                                            name="conf_mdp"
                                                                                        />
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-5"></div>
                                                                                <div class="col-md-4">
                                                                                    <button class="btn btn-sa-pill btn-outline-danger" type="submit" name="change">Changer le mot de passe</button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="tab-pane fade" id="cmpts" role="tabpanel" aria-labelledby="cmpts-tab">
                                                            <form action="./parametre/compte/ajtcmpt.php" method="POST">
                                                                <div class="row mb-3">
                                                                
                                                                    <div class="col-md-3">
                                                                        <input
                                                                            type="text"
                                                                            class="form-control"
                                                                            id="validationCustom01"
                                                                            required=""
                                                                            placeholder="Nom"
                                                                            name="nom"
                                                                        />
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <input
                                                                            type="text"
                                                                            class="form-control"
                                                                            id="validationCustom02"
                                                                            required=""
                                                                            placeholder="Prénom"
                                                                            name="prenom"
                                                                        />
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <input
                                                                            type="email"
                                                                            class="form-control"
                                                                            id="validationCustomUsername"
                                                                            aria-describedby="inputGroupPrepend"
                                                                            required=""
                                                                            placeholder="exemple@email.com"
                                                                            name="email"
                                                                        />
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <button class="btn btn-sa-pill btn-outline-info" type="submit" name="ajouter"><i class="fas fa-user-plus"></i></button>
                                                                    </div>
                                                                
                                                                </div>
                                                            </form>
                                                            <div class="card">
                                                                <div class="card-body">
                                                                    <?php require_once "./parametre/compte/affcmpt.php"; ?>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                </div>
                            </div>
                            <div class="sa-collapse">
                                <div class="sa-collapse__body collapse" id="collapseExample2">
                                    <div class="sa-collapse__content">
                                        <div class="py-3"></div>
                                        <div class="card">
                                            <div class="card-header">
                                                <ul class="nav nav-pills" role="tablist">
                                                    <li class="nav-item" role="presentation">
                                                        <button
                                                            class="nav-link active"
                                                            id="pills-home-tab"
                                                            data-bs-toggle="pill"
                                                            data-bs-target="#pills-home"
                                                            type="button"
                                                            role="tab"
                                                            aria-controls="pills-home"
                                                            aria-selected="true"
                                                        >
                                                        Détails
                                                        </button>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <button
                                                            class="nav-link"
                                                            id="pills-profile-tab"
                                                            data-bs-toggle="pill"
                                                            data-bs-target="#pills-profile"
                                                            type="button"
                                                            role="tab"
                                                            aria-controls="pills-profile"
                                                            aria-selected="false"
                                                        >
                                                        Réseaux sociaux
                                                        </button>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <button
                                                            class="nav-link"
                                                            id="pills-contact-tab"
                                                            data-bs-toggle="pill"
                                                            data-bs-target="#pills-contact"
                                                            type="button"
                                                            role="tab"
                                                            aria-controls="pills-contact"
                                                            aria-selected="false"
                                                        >
                                                        Page d'accueil
                                                        </button>
                                                    </li>
                                                    <li class="nav-item" role="presentation">
                                                        <button
                                                            class="nav-link"
                                                            id="pills-contact-tab"
                                                            data-bs-toggle="pill"
                                                            data-bs-target="#pills-propos"
                                                            type="button"
                                                            role="tab"
                                                            aria-controls="pills-propos"
                                                            aria-selected="false"
                                                        >
                                                        À propos de nous
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="card-body">
                                                <div class="tab-content">
                                                    <div
                                                        class="tab-pane fade show active"
                                                        id="pills-home"
                                                        role="tabpanel"
                                                        aria-labelledby="pills-home-tab"
                                                    > 
                                                        
                                                        <div class="alert alert-primary mb-0 alert-sa-has-icon" role="alert">
                                                            <div class="alert-sa-icon">
                                                                <svg
                                                                    xmlns="http://www.w3.org/2000/svg"
                                                                    width="1em"
                                                                    height="1em"
                                                                    viewBox="0 0 24 24"
                                                                    fill="none"
                                                                    stroke="currentColor"
                                                                    stroke-width="2"
                                                                    stroke-linecap="round"
                                                                    stroke-linejoin="round"
                                                                    class="feather feather-info"
                                                                >
                                                                    <circle cx="12" cy="12" r="10"></circle>
                                                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                                                </svg>
                                                            </div>
                                                            <div class="alert-sa-content">Vos clients utiliseront ces informations pour vous contacter.</div>
                                                        </div><br>
                                                       <?php 
                                                                $stmt1 = $conn->prepare("SELECT * FROM store_info WHERE id_store=1");//session
                                                                $stmt1->execute();
                                                                $infos = $stmt1->fetchAll();
                                                                foreach($infos as $info) 
                                                                {   
                                                        ?>
                                                        <form class="row g-4" action="./parametre/general/ajtdetail.php" method="POST" enctype="multipart/form-data">
                                                            <div class="col-md-4">
                                                                <label for="validationCustom01" class="form-label">Nom de la boutique</label
                                                                ><input
                                                                    type="text"
                                                                    class="form-control"
                                                                    id="validationCustom01"
                                                                    name="nom"
                                                                    value="<?php echo $info['nom_store'];?>"
                                                                />
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="validationCustomUsername" class="form-label">E-mail de la boutique</label>
                                                                <div class="input-group has-validation">
                                                                    <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-at"></i></span
                                                                    ><input
                                                                        type="text"
                                                                        class="form-control"
                                                                        id="validationCustomUsername"
                                                                        aria-describedby="inputGroupPrepend"
                                                                        name="email"
                                                                        value="<?php echo $info['email'];?>"
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="validationCustomUsername" class="form-label">Téléphone</label>
                                                                <div class="input-group has-validation">
                                                                    <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-phone-alt"></i></span
                                                                    ><input
                                                                        type="text"
                                                                        class="form-control"
                                                                        id="validationCustomUsername"
                                                                        aria-describedby="inputGroupPrepend"
                                                                        name="tele"
                                                                        value="<?php echo $info['telephone'];?>"
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label for="validationCustomUsername" class="form-label">Adresse</label>
                                                                <div class="input-group has-validation">
                                                                    <span class="input-group-text" id="inputGroupPrepend"><i class="fas fa-map-pin"></i></span
                                                                    ><input
                                                                        type="text"
                                                                        class="form-control"
                                                                        aria-describedby="inputGroupPrepend"
                                                                        name="adresse"
                                                                        value="<?php echo $info['adresse'];?>"
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="validationCustom04" class="form-label">Pays</label
                                                                ><input
                                                                        type="text"
                                                                        class="form-control"
                                                                        aria-describedby="inputGroupPrepend"
                                                                        name="pays"
                                                                        value="<?php echo $info['pays'];?>"
                                                                    />
                                                            </div>
                                                            <div class="col-md-3">
                                                                <label for="validationCustom05" class="form-label">Ville</label
                                                                ><input type="text" class="form-control" name="ville" value="<?php echo $info['ville'];?>"/>
                                                            </div>
                                                            <div class="col-md-6" data-bs-toggle="tooltip" data-bs-placement="top" title=" la taille doit être de:133 x 17">
                                                                <label for="formFile-2-nl" class="form-label">Logo</label
                                                                    ><input type="file" class="form-control" name="logo" />
                                                            </div>
                                                            <div class="col-md-6" data-bs-toggle="tooltip" data-bs-placement="top" title=" la taille doit être de: 32 x 32 ou 16 x 16">
                                                                <label for="formFile-2-nl" class="form-label">Favicon</label
                                                                    ><input type="file" class="form-control" name="favicon" />
                                                            </div>
                                                            <div class="col-md-5"></div>
                                                            <div class="col-md-4">
                                                                <button class="btn btn-sa-pill btn-outline-dark" type="submit" name="detail">Enregitrer</button>
                                                            </div>

                                                        </form>
                                                        
                                                    </div>
                                                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                                        <form class="row g-4" action="./parametre/general/ajtdetail.php" method="POST">
                                                            <div class="col-md-4">
                                                                <label for="validationCustom01" class="form-label">URL Instagram</label>
                                                                <div class="input-group has-validation">
                                                                    <span class="input-group-text" id="inputGroupPrepend"><i class="fab fa-instagram"></i></span
                                                                    ><input
                                                                        type="text"
                                                                        class="form-control"
                                                                        id="validationCustomUsername"
                                                                        aria-describedby="inputGroupPrepend"
                                                                        name="instagram"
                                                                        <?php if ($info['instagram']==null) {?>
                                                                            placeholder="https://"
                                                                        <?php }else {?>
                                                                            value="<?php echo $info['instagram'];?>"
                                                                        <?php } ?>
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="validationCustom02" class="form-label">URL Twitter</label>
                                                                <div class="input-group has-validation">
                                                                    <span class="input-group-text" id="inputGroupPrepend"><i class="fab fa-twitter"></i></span
                                                                    ><input
                                                                        type="text"
                                                                        class="form-control"
                                                                        id="validationCustomUsername"
                                                                        aria-describedby="inputGroupPrepend"
                                                                        name="twitter"
                                                                        <?php if ($info['twitter']==null) {?>
                                                                            placeholder="https://"
                                                                        <?php }else {?>
                                                                            value="<?php echo $info['twitter'];?>"
                                                                        <?php } ?>
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="validationCustomUsername" class="form-label">URL Facebook</label>
                                                                <div class="input-group has-validation">
                                                                    <span class="input-group-text" id="inputGroupPrepend"><i class="fab fa-facebook"></i></span
                                                                    ><input
                                                                        type="text"
                                                                        class="form-control"
                                                                        id="validationCustomUsername"
                                                                        aria-describedby="inputGroupPrepend"
                                                                        name="facebook"
                                                                        <?php if ($info['facebook']==null) {?>
                                                                            placeholder="https://"
                                                                        <?php }else {?>
                                                                            value="<?php echo $info['facebook'];?>"
                                                                        <?php } ?>
                                                                    />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-5"></div>
                                                            <div class="col-md-4">
                                                                <button class="btn btn-sa-pill btn-outline-dark" type="submit" name="rs">Enregitrer</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    
                                                    <div class="tab-pane fade" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab">
                                                        <form class="row g-4" action="./parametre/general/ajtdetail.php" method="POST" enctype="multipart/form-data">
                                                            <div class="col-md-4">
                                                                <label for="validationCustom01" class="form-label">Titre 1</label>
                                                                <div class="input-group has-validation">
                                                                    <input type="text" class="form-control" aria-describedby="inputGroupPrepend" value="<?php echo $info['titre1'];?>" name="titre1"/>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4">
                                                                <label for="validationCustom02" class="form-label">Titre 2</label>
                                                                <div class="input-group has-validation">
                                                                    <input type="text" class="form-control" aria-describedby="inputGroupPrepend" value="<?php echo $info['titre2'];?>" name="titre2"/>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4"  data-bs-toggle="tooltip" data-bs-placement="top" title="La taille doit être de: 1881 x 930">
                                                                <label for="validationCustomUsername" class="form-label">Image d'accueil</label>
                                                                <div class="input-group has-validation">
                                                                    <input type="file" class="form-control" name="accueil_img" />
                                                                </div>
                                                            </div>
                                                            <div class="col-md-5"></div>
                                                            <div class="col-md-4">
                                                                <button class="btn btn-sa-pill btn-outline-dark" type="submit" name="accueil">Enregitrer</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <div class="tab-pane fade" id="pills-propos" role="tabpanel" aria-labelledby="pills-contact-tab">
                                                        <form class="row g-4" action="./parametre/general/apropos.php" method="POST">
                                                            <div class="col-md-12">
                                                                <label for="validationCustom01" class="form-label">À propos de nous</label>
                                                                <div class="input-group has-validation">
                                                                    <textarea name="propos" cols="130" rows="10"><?php echo $info['propos'];?></textarea>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-5"></div>
                                                            <div class="col-md-4">
                                                                <button class="btn btn-sa-pill btn-outline-dark" type="submit" name="enrg">Enregitrer</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                    <?php } ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="sa-collapse">
                                <div class="sa-collapse__body collapse" id="collapseExample3">
                                    <div class="sa-collapse__content">
                                        <div class="py-3"></div>
                                        <div class="card card-body">
                                            <form action="./parametre/typeliv/ajtypeliv.php" method="POST">
                                                <div class="row mb-3">
                                                
                                                    <div class="col-md-3">
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="validationCustom01"
                                                            name="nom"
                                                            placeholder="Nom"
                                                            required
                                                        />
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input
                                                            type="text"
                                                            class="form-control"
                                                            id="validationCustom02"
                                                            name="compagnie"
                                                            placeholder="Compagnie"
                                                            required
                                                        />
                                                    </div>
                                                    <div class="col-md-2">
                                                        <input
                                                            type="number"
                                                            class="form-control"
                                                            id="validationCustomUsername"
                                                            aria-describedby="inputGroupPrepend"
                                                            name="duree"
                                                            required min="0" step="1"
                                                            placeholder="(Jours)"
                                                        />
                                                    </div>
                                                    <div class="col-md-3">
                                                        <input
                                                            type="number"
                                                            class="form-control"
                                                            id="validationCustomUsername"
                                                            aria-describedby="inputGroupPrepend"
                                                            required min="0" step="0.1"
                                                            name="prix"
                                                            placeholder="0.0"
                                                        />
                                                    </div>
                                                    <div class="col-md-1">
                                                        <button class="btn btn-sa-pill btn-outline-info" type="submit" name="ajouter"><i class="fas fa-user-plus"></i></button>
                                                    </div>
                                                
                                                </div>
                                            </form>
                                            <div class="card">
                                                <div class="card-body">
                                                    <table class="table mb-0">
                                                        <thead class="table-info">
                                                            <tr>
                                                                <th scope="col">#</th>
                                                                <th scope="col">Nom</th>
                                                                <th scope="col">Compagnie</th>
                                                                <th scope="col">Durée(jours)</th>
                                                                <th scope="col">Prix</th>
                                                                <th scope="col">Date de création</th>
                                                                <th scope="col"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                        <?php 
                                                                $stmt2 = $conn->prepare("SELECT * FROM type_livraison");//session
                                                                $stmt2->execute();
                                                                $types = $stmt2->fetchAll();
                                                                foreach($types as $type) 
                                                                {   
                                                        ?>
                                                            <tr>
                                                                <th scope="row"><?php echo $type['id_liv'];?></th>
                                                                <td><?php echo $type['nom'];?></td>
                                                                <td><?php echo $type['compagnie'];?></td>
                                                                <td><span class="badge badge-sa-pill badge-sa-info"><?php echo $type['duree'];?></span></td>
                                                                <td><?php echo $type['prix'];?> MAD</td>
                                                                <td><?php echo $type['date'];?></td>
                                                                <td><form action="./parametre/typeliv/ajtypeliv.php" method="post">
                                                                        <button class="btn btn-sm btn-sa-pill btn-outline-success" type="button"data-bs-toggle="modal"data-bs-target="#Modal<?php echo $type['id_liv'];?>"><i class="fas fa-pen"></i></button>
                                                                        <input type="hidden" name="id_liv" value="<?php echo $type['id_liv'];?>">
                                                                        <button class="btn btn-sm btn-sa-pill btn-outline-danger" type="submit" name="supp"><i class="fas fa-trash"></i></button>
                                                                    </form>
                                                                </td>
                                                            </tr>

                                                            <div
                                                                class="modal fade"
                                                                id="Modal<?php echo $type['id_liv'];?>"
                                                                tabindex="-1"
                                                                aria-labelledby="exampleModalLabel"
                                                                aria-hidden="true"
                                                            >
                                                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                                                    <form action="./parametre/typeliv/ajtypeliv.php" method="post">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h5 class="modal-title" id="exampleModalLabel">Modifier type de livraison</h5>
                                                                            <button
                                                                                type="button"
                                                                                class="sa-close sa-close--modal"
                                                                                data-bs-dismiss="modal"
                                                                                aria-label="Close"
                                                                            ></button>
                                                                        </div>
                                                                        <div class="modal-body">
                                                                            <div class="row mb-3">
                                                
                                                                                <div class="col-md-4">
                                                                                    <input type="hidden" name="id_liv" value="<?php echo $type['id_liv'];?>">
                                                                                    <input
                                                                                        type="text"
                                                                                        class="form-control"
                                                                                        id="validationCustom01"
                                                                                        name="nom"
                                                                                        required
                                                                                        value="<?php echo $type['nom'];?>"
                                                                                    />
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <input
                                                                                        type="text"
                                                                                        class="form-control"
                                                                                        id="validationCustom02"
                                                                                        name="compagnie"
                                                                                        required
                                                                                        value="<?php echo $type['compagnie'];?>"
                                                                                    />
                                                                                </div>
                                                                                <div class="col-md-2">
                                                                                    <input
                                                                                        type="number"
                                                                                        class="form-control"
                                                                                        id="validationCustomUsername"
                                                                                        aria-describedby="inputGroupPrepend"
                                                                                        name="duree"
                                                                                        required min="0" step="1"
                                                                                        required
                                                                                        value="<?php echo $type['duree'];?>"
                                                                                    />
                                                                                </div>
                                                                                <div class="col-md-2">
                                                                                    <input
                                                                                        type="number"
                                                                                        class="form-control"
                                                                                        id="validationCustomUsername"
                                                                                        aria-describedby="inputGroupPrepend"
                                                                                        required min="0" step="0.1"
                                                                                        name="prix"
                                                                                        required
                                                                                        value="<?php echo $type['prix'];?>"
                                                                                    />
                                                                                </div>
                                                                            
                                                                            </div>
                                                                        </div>
                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                                                            <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
                                                                        </div>
                                                                    </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        <?php } ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="sa-collapse">
                                <div class="sa-collapse__body collapse" id="collapseExample4">
                                    <div class="sa-collapse__content">
                                        <div class="py-3"></div>
                                        <div class="card card-body">
                                            <div class="accordion" id="accordion-2">
                                            <?php 
                                                include_once('../connection.php');
                                                $a=1;
                                                $stmt = $conn->prepare("SELECT * FROM payement_info WHERE id_info=1 ");
                                                $stmt->execute();
                                                $ps = $stmt->fetchAll();
                                                foreach($ps as $p) 
                                                {   $cod=$p['cod'];
                                                    $paypal=$p['paypal'];
                                                    $stripe=$p['stripe'];
                                                }
                                            ?>
                                                <div class="accordion-item card">
                                                    <div class="row">
                                                        <div class="col-md-11">
                                                            <h2 class="accordion-header" id="accordion-2-item-0-header">
                                                                <button
                                                                    class="accordion-button"
                                                                    type="button"
                                                                >
                                                                Paiement à la livraison (COD)
                                                                </button>
                                                            </h2>
                                                        </div>
                                                        <div class="col-md-1" style="padding-top: 8px;">
                                                            <h5><label class="form-check form-switch">
                                                            <input type="checkbox" id="1" name="cod" class="form-check-input pay" <?php echo ($cod==1) ? "checked" : "" ; ?>  value="1"/>
                                                            </label></h5>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item card mt-4">
                                                <div class="row">
                                                        <div class="col-md-11">
                                                            <h2 class="accordion-header" id="accordion-2-item-0-header">
                                                                <button
                                                                    class="accordion-button"
                                                                    type="button"
                                                                >
                                                                PayPal
                                                                </button>
                                                            </h2>
                                                        </div>
                                                        <div class="col-md-1" style="padding-top: 8px;">
                                                            <h5><label class="form-check form-switch">
                                                            <input type="checkbox" id="2" name="pp" class="form-check-input pay" <?php echo ($paypal==1) ? "checked" : "" ; ?> value="2"/>
                                                            </label></h5>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="accordion-item card mt-4">
                                                    <div class="row">
                                                        <div class="col-md-11">
                                                            <h2 class="accordion-header" id="accordion-2-item-0-header">
                                                                <button
                                                                    class="accordion-button"
                                                                    type="button"
                                                                >
                                                                Stripe
                                                                </button>
                                                            </h2>
                                                        </div>
                                                        <div class="col-md-1" style="padding-top: 8px;">
                                                            <h5><label class="form-check form-switch">
                                                            <input type="checkbox" id="3" name="str" class="form-check-input pay" <?php echo ($stripe==1) ? "checked" : "" ; ?> value="3"/>
                                                            </label></h5>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- sa-app__body / end -->
            </div>
            <!-- sa-app__content / end -->
            <!-- sa-app__toasts -->
            <div class="sa-app__toasts toast-container bottom-0 end-0"></div>
            <!-- sa-app__toasts / end -->
        </div>
        <!-- sa-app / end -->
        <!-- scripts -->
        <script src="./parametre/fonction.js"></script>
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/feather-icons/feather.min.js"></script>
        <script src="vendor/simplebar/simplebar.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="vendor/highlight.js/highlight.pack.js"></script>
        <script src="vendor/quill/quill.min.js"></script>
        <script src="vendor/air-datepicker/js/datepicker.min.js"></script>
        <script src="vendor/air-datepicker/js/i18n/datepicker.en.js"></script>
        <script src="vendor/select2/js/select2.min.js"></script>
        <script src="vendor/fontawesome/js/all.min.js" data-auto-replace-svg="" async=""></script>
        <script src="vendor/chart.js/chart.min.js"></script>
        <script src="vendor/datatables/js/jquery.dataTables.min.js"></script>
        <script src="vendor/datatables/js/dataTables.bootstrap5.min.js"></script>
        <script src="vendor/nouislider/nouislider.min.js"></script>
        <script src="vendor/fullcalendar/main.min.js"></script>
        <script src="js/stroyka.js"></script>
        <script src="js/custom.js"></script>
        <script src="js/calendar.js"></script>
        <script src="js/demo.js"></script>
        <script src="js/demo-chart-js.js"></script>
    </body>
</html>
