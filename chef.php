<?php
session_start();
require 'conexion.php';

// Validar que sea el Chef (Rol 2)
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 2) {
    header("Location: index.php"); exit();
}

// Consultar los pedidos uniendo las tablas para obtener los nombres reales
$sql = "SELECT orders.id, users.username AS cliente, dishes.name AS plato, orders.quantity, orders.status 
        FROM orders 
        JOIN users ON orders.user_id = users.id 
        JOIN dishes ON orders.dish_id = dishes.id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cocina - Chef</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-warning">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1 text-dark">Restaurante - Cocina</span>
            <a href="logout.php" class="btn btn-danger btn-sm">Cerrar Sesión</a>
        </div>
    </nav>
    <div class="container mt-5">
        <h2>Chef en turno: <?php echo $_SESSION['username']; ?></h2>
        <hr>
        <h4>Monitor de Pedidos</h4>
        
        <table class="table table-bordered table-striped bg-white mt-3">
            <thead class="table-dark">
                <tr>
                    <th># Orden</th>
                    <th>Cliente / Camarero</th>
                    <th>Plato</th>
                    <th>Cantidad</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['cliente']; ?></td>
                            <td><?php echo $row['plato']; ?></td>
                            <td><?php echo $row['quantity']; ?></td>
                            <td><span class="badge bg-info text-dark"><?php echo $row['status']; ?></span></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">No hay pedidos registrados en el sistema.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>