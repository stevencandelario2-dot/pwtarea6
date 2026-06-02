<?php
session_start();
require 'conexion.php';

if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 1 && isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM dishes WHERE id = $id");
}
header("Location: menu_admin.php");
exit();
?>