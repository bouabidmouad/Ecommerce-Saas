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
        <title>SOUQ Admin</title>
        <!-- icon -->
        <link rel="icon" type="image/png" href="images/favicon.png" />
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
                        <div class="sa-toolbar__item d-sm-none">
                            <button class="sa-toolbar__button" type="button" aria-label="Show search" data-sa-action="show-search">
                                <svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 16 16" fill="currentColor">
                                    <path
                                        d="M16.243 14.828C16.243 14.828 16.047 15.308 15.701 15.654C15.34 16.015 14.828 16.242 14.828 16.242L10.321 11.736C9.247 12.522 7.933 13 6.5 13C2.91 13 0 10.09 0 6.5C0 2.91 2.91 0 6.5 0C10.09 0 13 2.91 13 6.5C13 7.933 12.522 9.247 11.736 10.321L16.243 14.828ZM6.5 2C4.015 2 2 4.015 2 6.5C2 8.985 4.015 11 6.5 11C8.985 11 11 8.985 11 6.5C11 4.015 8.985 2 6.5 2Z"
                                    ></path>
                                </svg>
                            </button>
                        </div>
                        
                       <?php include_once './menu.php';?>
                        
                    </div>
                    <div class="sa-toolbar__shadow"></div>
                </div>
                <!-- sa-app__toolbar / end -->
                <!-- sa-app__body -->

<?php 

include_once '../connection.php';

$q="SELECT SUM(total), COUNT(id_cmnd) from commande";

$stmt = $conn->prepare($q);

$stmt->execute();

$r = $stmt->fetch(); 


$q2="SELECT p.id_prod, COUNT(id_cmnd) as nbr_commande, nom from panier p, produit prod where p.id_prod = prod.id_prod group by p.id_prod order by COUNT(id_cmnd) DESC lIMIT 3";

$stmt2 = $conn->prepare($q2);

$stmt2->execute();

$r2 = $stmt2->fetchAll(); 


$stmt3 = $conn->prepare($q2);

$stmt3->execute();

$r3 = $stmt3->fetch(); 


$q4="SELECT com.id_cmnd, statut_cmnd, prenom, nom, total FROM commande com, client cl where com.id_clt = cl.id_clt order by com.id_cmnd asc limit 6";

$stmt4 = $conn->prepare($q4);

$stmt4->execute();

$r4 = $stmt4->fetchAll();




//$stmt5->execute();
//$r6 = $stmt5->fetch();


?>
                <div id="top" class="sa-app__body px-2 px-lg-4">
                    <div class="container pb-6">
                        <div class="py-5">
                            <div class="row g-4 align-items-center">
                                <div class="col"><h1 class="h3 m-0">Tableaux de bord</h1></div>
                            </div>
                        </div>
                        <div class="row g-4 g-xl-5">
                            <div class="col-12 col-md-4 d-flex">
                                <div class="card saw-indicator flex-grow-1" data-sa-container-query='{"340":"saw-indicator--size--lg"}'>
                                    <div class="sa-widget-header saw-indicator__header">
                                        <h2 class="sa-widget-header__title">Total des ventes</h2>
                                    </div>
                                    <div class="saw-indicator__body">
                                        <div class="saw-indicator__value"><?php echo number_format($r['0'],2)." MAD"; ?></div>
                                        <div class="saw-indicator__delta saw-indicator__delta--rise">
                                            <div class="saw-indicator__delta-direction">
                                                <!--<svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="currentColor">
                                                    <path d="M9,0L8,6.1L2.8,1L9,0z"></path>
                                                    <circle cx="1" cy="8" r="1"></circle>
                                                    <rect
                                                        x="0"
                                                        y="4.5"
                                                        transform="matrix(0.7071 -0.7071 0.7071 0.7071 -2.864 4.0858)"
                                                        width="7.1"
                                                        height="2"
                                                    ></rect>
                                                </svg> -->
                                            </div>
                                        <!--    <div class="saw-indicator__delta-value">34.7%</div> -->
                                        </div>
                                       <!-- <div class="saw-indicator__caption">Par rapport à avril 2022</div> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 d-flex">
                                <div class="card saw-indicator flex-grow-1" data-sa-container-query='{"340":"saw-indicator--size--lg"}'>
                                    <div class="sa-widget-header saw-indicator__header">
                                        <h2 class="sa-widget-header__title">Valeur moyenne de la commande</h2>
                                    </div>
                                    <div class="saw-indicator__body">
                                        <div class="saw-indicator__value">
                                            <?php 

                                            $v = $r['0']/$r['1'];

                                            echo number_format($v,2)." MAD"; 
                                            

                                            ?>
                                        </div>
                                        <div class="saw-indicator__delta saw-indicator__delta--fall">
                                            <div class="saw-indicator__delta-direction">
                                               <!-- <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="currentColor">
                                                    <path d="M2.8,8L8,2.9L9,9L2.8,8z"></path>
                                                    <circle cx="1" cy="1" r="1"></circle>
                                                    <rect
                                                        x="0"
                                                        y="2.5"
                                                        transform="matrix(0.7071 0.7071 -0.7071 0.7071 3.5 -1.4497)"
                                                        width="7.1"
                                                        height="2"
                                                    ></rect>
                                                </svg> -->
                                            </div>
                                         <!--   <div class="saw-indicator__delta-value">12.0%</div> -->
                                        </div>
                                    <!--    <div class="saw-indicator__caption">Par rapport à avril 2022</div> -->
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 col-md-4 d-flex">
                                <div class="card saw-indicator flex-grow-1" data-sa-container-query='{"340":"saw-indicator--size--lg"}'>
                                    <div class="sa-widget-header saw-indicator__header">
                                        <h2 class="sa-widget-header__title">Total des commandes</h2>
                                    </div>
                                    <div class="saw-indicator__body">
                                        <div class="saw-indicator__value"><?php echo $r['1']; ?></div>
                                        <div class="saw-indicator__delta saw-indicator__delta--rise">
                                          <!--  <div class="saw-indicator__delta-direction">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="9" height="9" viewBox="0 0 9 9" fill="currentColor">
                                                    <path d="M9,0L8,6.1L2.8,1L9,0z"></path>
                                                    <circle cx="1" cy="8" r="1"></circle>
                                                    <rect
                                                        x="0"
                                                        y="4.5"
                                                        transform="matrix(0.7071 -0.7071 0.7071 0.7071 -2.864 4.0858)"
                                                        width="7.1"
                                                        height="2"
                                                    ></rect>
                                                </svg>
                                            </div> -->
                                          <!--  <div class="saw-indicator__delta-value">27.9%</div> -->
                                        </div>
                                      <!--  <div class="saw-indicator__caption">Par rapport à avril 2022</div> -->
                                    </div>
                                </div>
                            </div>

                          
 
                            

                            



                            <div class="col-12 col-lg-4 col-xxl-3 d-flex">
                                <div class="card flex-grow-1 saw-pulse" data-sa-container-query='{"560":"saw-pulse--size--lg"}'>
                                    <div class="sa-widget-header saw-pulse__header">
                                        <h2 class="sa-widget-header__title">Top produits</h2>
                                    </div>
                                    <div class="saw-pulse__counter"><?php echo $r3['1']; ?></div>
                                    <div class="sa-widget-table saw-pulse__table">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>Produits</th>
                                                    <th class="text-end">Nombre commandes</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            <?php foreach($r2 as $p){ ?>    
                                                <tr>
                                                    <td><a class="text-reset"><?php echo $p['2']; ?></a></td>
                                                    <td class="text-end"><?php echo $p['1']; ?></td>
                                                </tr>
                                            <?php }; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>



                            <div class="col-12 col-xl-8 d-flex">
                                <div class="card flex-grow-1 saw-table">
                                    <div class="sa-widget-header saw-table__header">
                                        <h2 class="sa-widget-header__title">Dernières commandes</h2>
                                    </div>
                                    <div class="saw-table__body sa-widget-table text-nowrap">
                                        <table>
                                            <thead>
                                                <tr>
                                                    <th>N.</th>
                                                    <th>Pays</th>
                                                    <th>Client</th>
                                                    <th>Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($r4 as $row) {?>

                                                <tr>
                                                    <td><a href="app-order.php?id=<?php echo $row['0'];?>" class="text-reset"><?php echo $row['0'];?></a></td>
                                                    <td><img src="vendor/flag-icons/24/MA.png" class="sa-language-icon d-block" alt="" title="MA" /></td>
                                                    <td>
                                                        <div class="d-flex align-items-center">

                                                            <div><a class="text-reset"><?php echo $row['2']." ".$row['3'] ;?></a></div>
                                                        </div>
                                                    </td>
                                                    <td><?php echo $row['4']. " MAD";?></td>
                                                </tr>
                                             <?php }; ?>           


                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>










                                        </table>
                                    </div>
                                </div>
                            </div>





  
                            
  
                        </div>
                    </div>
                </div>
                <!-- sa-app__body / end -->
                <!-- sa-app__footer -->
                <div class="sa-app__footer d-block d-md-flex">
                    <!-- copyright -->
                    SOUQ Admin © 2022
                    <div class="m-auto"></div>
                    <div>
                        PFE
                    </div>
                    <!-- copyright / end -->
                </div>
                <!-- sa-app__footer / end -->
            </div>
            <!-- sa-app__content / end -->
            <!-- sa-app__toasts -->
            <div class="sa-app__toasts toast-container bottom-0 end-0"></div>
            <!-- sa-app__toasts / end -->
        </div>
        <!-- sa-app / end -->
        <!-- scripts -->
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
