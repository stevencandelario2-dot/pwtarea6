<?php
session_start();
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 3) {
    header("Location: index.php"); exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sala - Camarero</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-success">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">Restaurante - Sala</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </nav>
    <div class="container mt-5">
        <h2>Camarero: <?php echo $_SESSION['username']; ?></h2>
        <hr>
        <button class="btn btn-success mb-3">Tomar Nuevo Pedido</button>
        <h4>Mis Pedidos Asignados</h4>
        <div class="alert alert-secondary">Aquí se listarán los pedidos para actualizar a "Entregado".</div>
    </div>
</body>
</html>