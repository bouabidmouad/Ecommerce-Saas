<?php
$servername = "localhost";
$username = "root";
$password = "";

try {
$conn = new PDO("mysql:host=$servername;dbname=souq;charset=utf8mb4", $username,$password);

// définir le mode erreur du PDO sur exception

$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
return $conn;
} catch(PDOException $e) {
echo " Connection echec: " . $e->getMessage();
}
?>