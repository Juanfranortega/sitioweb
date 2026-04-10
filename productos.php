<?php
session_start();
require 'database.php'; 
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$sql = "SELECT p.id, p.nombre, p.precio, p.categoria_id, c.nombre AS nombre_categoria 
        FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC";
$lista_productos = $conexion->query($sql)->fetchAll();
$lista_categorias = $conexion->query("SELECT * FROM categorias ORDER BY nombre ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Inventario</title>
    <style>
        /* ESTILOS GENERALES */
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background-color: #f4f4f9; 
            margin: 0; 
            padding: 0; 
        }

        h2, h3 { 
            color: #004de6; 
            margin-bottom: 20px;
        }
        
        label { 
            font-weight: bold; 
            color: #333; 
            display: block;
            margin-bottom: 5px;
        }
        
        /* BARRA DE NAVEGACIÓN */
        .navbar { 
            background: #000000; 
            padding: 15px 30px; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h2 { 
            color: white; 
            margin: 0; 
        }

        .nav-links a { 
            color: white; 
            text-decoration: none; 
            font-weight: bold; 
            margin-right: 20px; 
            transition: color 0.3s ease;
        }

        .nav-links a:hover { 
            color: #004de6; 
        }

        .btn-logout { 
            background-color: #dc3545; 
            color: white; 
            padding: 8px 15px; 
            text-decoration: none; 
            border-radius: 4px; 
            font-weight: bold; 
            border: none; 
            cursor: pointer; 
            transition: background 0.3s;
        }

        .btn-logout:hover {
            background-color: #a71d2a;
        }
        
        /* ESTRUCTURA DE CONTENEDORES */
        .container { 
            display: flex; 
            gap: 25px; 
            margin: 30px; 
            align-items: flex-start; 
        }

        .card { 
            background: white; 
            padding: 25px; 
            border-radius: 10px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
            width: 100%; 
        }
        
        /* FORMULARIOS */
        input[type="text"], 
        input[type="number"], 
        select { 
            width: 100%; 
            padding: 12px; 
            margin-bottom: 15px; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            box-sizing: border-box; 
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #004de6;
            box-shadow: 0 0 0 3px rgba(0, 77, 230, 0.1);
        }

        .btn-primary { 
            background-color: #004de6; 
            color: white; 
            border: none; 
            padding: 12px; 
            border-radius: 6px; 
            cursor: pointer; 
            width: 100%; 
            font-weight: bold; 
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover { 
            background-color: #003bb3; 
            transform: translateY(-1px);
        }
        
        /* TABLAS DE DATOS */
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
            background-color: white;
        }

        table th, table td { 
            padding: 15px; 
            text-align: left; 
            border-bottom: 1px solid #eee;
        }

        table th { 
            background-color: #004de6; 
            color: white; 
            font-size: 14px;
            text-transform: uppercase;
        }

        table tbody tr:nth-child(even) { 
            background-color: #fafafa; 
        }

        table tbody tr:hover { 
            background-color: #f1f4ff; 
        }

        /* BOTONES DE ACCIÓN EN TABLA */
        .btn-edit, .btn-delete {
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            margin-right: 5px;
            transition: opacity 0.3s;
        }

        .btn-edit { background-color: orange; color: black; }
        .btn-delete { background-color: #dc3545; color: white; }
        
        .btn-edit:hover, .btn-delete:hover {
            opacity: 0.8;
        }

        /* DISEÑO RESPONSIVO */
        @media (max-width: 900px) {
            .container { flex-direction: column; margin: 15px; }
            .navbar { flex-direction: column; text-align: center; gap: 15px; }
            .table-responsive { overflow-x: auto; display: block; }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <h2>Inventario</h2>
        <div class="nav-links">
            <a href="dashboard.php">Inicio</a>
            <a href="categorias.php">Categorías</a>
            <a href="index.php" class="btn-logout">Cerrar Sesion</a>
        </div>
    </div>
    <div class="container">
        <div class="card" style="flex: 1;">
            <h3 id="titulo_form">Nuevo Producto</h3>
            <form id="form_producto">
                <input type="hidden" id="id_producto" value="">
                <label>Nombre:</label>
                <input type="text" id="nombre" required>
                <label>Precio ($):</label>
                <input type="number" step="0.01" id="precio" required>
                <label>Categoría:</label>
                <select id="categoria_id" required>
                    <option value="">Selecciona...</option>
                    <?php foreach ($lista_categorias as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" id="btn_guardar" class="btn-primary">Guardar Producto</button>
            </form>
        </div>
        <div class="card" style="flex: 2;">
            <h3>Lista de Productos</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Categoría</th>
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_productos as $p): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                        <td>$<?php echo number_format($p['precio'], 2); ?></td>
                        <td><?php echo htmlspecialchars($p['nombre_categoria'] ? $p['nombre_categoria'] : 'Sin Categoría'); ?></td>
                        <td>
                            <button onclick="editar(<?php echo $p['id']; ?>, '<?php echo addslashes($p['nombre']); ?>', <?php echo $p['precio']; ?>, <?php echo $p['categoria_id']; ?>)" style="background:orange; border:none; padding:6px 10px; border-radius:3px; cursor:pointer; font-weight:bold;">Editar</button>
                            <button onclick="eliminar(<?php echo $p['id']; ?>)" style="background:#dc3545; color:white; border:none; padding:6px 10px; border-radius:3px; cursor:pointer; font-weight:bold;">Borrar</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function editar(id, nombre, precio, cat_id) {
            document.getElementById('id_producto').value = id;
            document.getElementById('nombre').value = nombre;
            document.getElementById('precio').value = precio;
            document.getElementById('categoria_id').value = cat_id;
            document.getElementById('titulo_form').innerText = "Editar Producto";
            document.getElementById('btn_guardar').innerText = "Actualizar Producto";
        }
        document.getElementById('form_producto').addEventListener('submit', function(e) {
            e.preventDefault();
            let id = document.getElementById('id_producto').value;
            let accion = (id === "") ? "crear" : "editar";
            let datos = new URLSearchParams();
            datos.append('accion', accion);
            datos.append('nombre', document.getElementById('nombre').value);
            datos.append('precio', document.getElementById('precio').value);
            datos.append('categoria_id', document.getElementById('categoria_id').value);
            if (accion === "editar") datos.append('id', id);
            fetch('api_productos.php', { method: 'POST', body: datos }).then(() => window.location.reload());
        });
        function eliminar(id) {
            if (confirm("¿Borrar producto?")) {
                fetch('api_productos.php', { method: 'POST', body: 'accion=eliminar&id=' + id, headers: {'Content-Type': 'application/x-www-form-urlencoded'} }).then(() => window.location.reload());
            }
        }
    </script>
</body>
</html>