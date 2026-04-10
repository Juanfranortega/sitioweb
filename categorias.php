<?php
session_start();
require 'database.php'; 
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }

$sentencia = $conexion->query("SELECT * FROM categorias ORDER BY id DESC");
$lista_categorias = $sentencia->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías - Inventario</title>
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
            <a href="productos.php">Productos</a>
            <a href="index.php" class="btn-logout">Cerrar Sesion</a>
        </div>
    </div>
    <div class="container">
        <div class="card" style="flex: 1;">
            <h3 id="formTitulo">Nueva Categoría</h3>
            <form id="form_categoria">
                <input type="hidden" id="id_categoria" value="">
                <label>Nombre de la Categoría:</label>
                <input type="text" id="nombre_categoria" required>
                <button type="submit" id="btn_guardar" class="btn-primary">Guardar Categoría</button>
            </form>
        </div>
        <div class="card" style="flex: 2;">
            <h3>Lista de Categorías</h3>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th style="width: 150px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lista_categorias as $cat): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($cat['nombre']); ?></td>
                        <td>
                            <button onclick="editar(<?php echo $cat['id']; ?>, '<?php echo addslashes($cat['nombre']); ?>')" style="background:orange; border:none; padding:6px 10px; border-radius:3px; cursor:pointer; font-weight:bold;">Editar</button>
                            <button onclick="eliminar(<?php echo $cat['id']; ?>)" style="background:#dc3545; color:white; border:none; padding:6px 10px; border-radius:3px; cursor:pointer; font-weight:bold;">Borrar</button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script>
        function editar(id, nombre) {
            document.getElementById('id_categoria').value = id;
            document.getElementById('nombre_categoria').value = nombre;
            document.getElementById('formTitulo').innerText = "Editar Categoría";
            document.getElementById('btn_guardar').innerText = "Actualizar Categoría";
        }
        document.getElementById('form_categoria').addEventListener('submit', function(e) {
            e.preventDefault();
            let id = document.getElementById('id_categoria').value;
            let accion = (id === "") ? "crear" : "editar";
            let datos = 'accion=' + accion + '&nombre=' + encodeURIComponent(document.getElementById('nombre_categoria').value);
            if (accion === "editar") datos += '&id=' + id;
            fetch('api_categorias.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: datos }).then(() => window.location.reload());
        });
        function eliminar(id) {
            if (confirm("¿Eliminar categoría?")) {
                fetch('api_categorias.php', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'accion=eliminar&id=' + id }).then(() => window.location.reload());
            }
        }
    </script>
</body>
</html>