<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 4) {
    header("Location: index.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Menú - Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-info">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Restaurante - Menú en Línea</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </nav>
    <div class="container mt-5">
        <h2>Hola, <?php echo $_SESSION['username']; ?></h2>
        <hr>
        <h4>Nuestro Menú</h4>
        <div class="alert alert-primary">Aquí se cargarán los platos disponibles de la base de datos para realizar un pedido.</div>
    </div>
</body>
</html>