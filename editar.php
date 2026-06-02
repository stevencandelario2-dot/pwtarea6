<?php
session_start();
require 'conexion.php';

// Validar seguridad
if (!isset($_SESSION['role_id']) || $_SESSION['role_id'] != 1) { 
    header("Location: index.php"); exit(); 
}

// Lógica para guardar los cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    
    $conn->query("UPDATE dishes SET name='$name', description='$desc', price='$price' WHERE id=$id");
    header("Location: menu_admin.php"); 
    exit();
}

// Consultar los datos actuales del plato
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM dishes WHERE id = $id");
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Plato</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 500px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Editar Plato</h3>
                <form method="POST">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Nombre del Plato</label>
                        <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Descripción</label>
                        <input type="text" name="description" class="form-control" value="<?php echo $row['description']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Precio ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 mb-2">Guardar Cambios</button>
                    <a href="menu_admin.php" class="btn btn-secondary w-100">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>