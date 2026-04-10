<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú Principal</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0; }
        
        .navbar { 
            background: #000000; 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
        }

        .navbar h2 { color: white; margin: 0; }

        .btn-salir { 
            background-color: #dc3545; 
            color: white; 
            padding: 8px 15px; 
            text-decoration: none; 
            border-radius: 4px; 
            font-weight: bold; 
        }

        .contenedor { 
            display: flex; 
            justify-content: center; 
            gap: 40px; 
            margin-top: 80px; 
            flex-wrap: wrap; 
            padding: 20px; 
        }

        .tarjeta-menu {
            background: white; 
            padding: 40px; 
            border-radius: 12px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center; 
            width: 300px; 
            text-decoration: none; 
            color: #333; 
            transition: transform 0.3s ease;
        }

        .tarjeta-menu:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 8px 25px rgba(0,77,230,0.2); 
        }

        .tarjeta-menu h3 { color: #004de6; font-size: 24px; }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Panel de Control</h2>
        <a href="index.php" class="btn-salir">Cerrar Sesión</a>
    </div>
    <div class="contenedor">
        <a href="categorias.php" class="tarjeta-menu">
            <h3>Categorías</h3>
            <p>Gestionar las clasificaciones de productos.</p>
        </a>
        <a href="productos.php" class="tarjeta-menu">
            <h3>Productos</h3>
            <p>Administrar el catálogo completo.</p>
        </a>
    </div>
</body>
</html>