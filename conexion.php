<?php
$host = "sql207.infinityfree.com";
$user = "if0_41885513";
$password = "kl65cqN7jx35Wx";
$dbname = "if0_41885513_calif";

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>