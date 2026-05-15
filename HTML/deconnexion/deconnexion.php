<?php
session_start();

if (isset($_SESSION['email'])) {
    unset($_SESSION['email']);
    unset($_SESSION['nom']);
    session_destroy();
    header("Location:../auth-sign-in.php");
} 


?>