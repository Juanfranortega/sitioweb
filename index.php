<?php
session_start();
require 'database.php';
$mensaje_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_input = $_POST['usuario'];
    $clave_input = $_POST['clave'];

    $sentencia = $conexion->prepare("SELECT * FROM usuarios WHERE username = :usuario LIMIT 1");
    $sentencia->execute(array('usuario' => $usuario_input)); 
    $usuario_encontrado = $sentencia->fetch();

    if ($usuario_encontrado && $usuario_encontrado['password'] === $clave_input) {
        $_SESSION['user_id'] = $usuario_encontrado['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $mensaje_error = "Usuario o contraseña incorrectos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
    <title>Login - Inventario</title>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            background-color: #767677;    
            margin: 0;                      
            height: 100vh;                  
            display: flex;                  
            justify-content: center;        
            align-items: center;            
        }

        .caja-login { 
            background: white;                          
            width: 300px;                               
            padding: 30px;                              
            border-radius: 8px;                         
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);    
            text-align: center;                         
        }

        .grupo-input { 
            margin-bottom: 15px;            
            text-align: left;               
        }

        .grupo-input label {
            font-weight: bold;
            color: #333;
        }

        .grupo-input input { 
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn-entrar { 
            width: 100%;
            padding: 10px;
            background-color: #005aba;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }

        .error { 
            color: red;
            margin-bottom: 15px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="caja-login">
        <h2>Iniciar Sesión</h2>
        <?php if ($mensaje_error != ""): ?>
            <div class="error"><?php echo $mensaje_error; ?></div>
        <?php endif; ?>
        <form method="POST" action="index.php">
            <div class="grupo-input">
                <label for="usuario">Usuario:</label>
                <input type="text" id="usuario" name="usuario" required>
            </div>
            <div class="grupo-input">
                <label for="clave">Contraseña:</label>
                <input type="password" id="clave" name="clave" required>
            </div>
            <button type="submit" class="btn-entrar">Entrar</button>
        </form>
    </div>
</body>
</html>