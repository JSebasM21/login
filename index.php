<?php
session_start();

// Si ya está logueado, redirigir al dashboard
if(isset($_SESSION['token'])) {
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Login - API</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .login-header h1 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .login-header p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e1e1e1;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .btn-login {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-error {
            background-color: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }
        
        .alert-success {
            background-color: #efe;
            color: #3c3;
            border: 1px solid #cfc;
        }
        
        .info-box {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 13px;
            color: #666;
        }
        
        .info-box strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <h1>🔐 Sistema de Login</h1>
            <p>Conecta con la API de autenticación</p>
        </div>
        
        <?php if(isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <?php 
                    $error = $_GET['error'];
                    
                    if($error == 'credenciales_invalidas') {
                        echo "❌ <strong>Usuario o contraseña incorrectos</strong><br>";
                        echo "<small>Verifica que tus credenciales sean correctas.</small>";
                        
                    } elseif($error == 'api_caida') {
                        echo "🔴 <strong>¡La API no está disponible!</strong><br>";
                        echo "<small>El servidor no responde. Intenta más tarde.</small>";
                        
                    } elseif($error == 'api_error') {
                        $code = isset($_GET['code']) ? $_GET['code'] : 'desconocido';
                        echo "⚠️ <strong>Error del servidor API</strong><br>";
                        echo "<small>Código de error: " . htmlspecialchars($code) . "</small>";
                        
                    } elseif($error == 'api_invalida') {
                        echo "⚠️ <strong>Respuesta inválida de la API</strong><br>";
                        echo "<small>La API no devolvió datos válidos.</small>";
                        
                    } elseif($error == 'sin_token') {
                        echo "⚠️ <strong>Error de autenticación</strong><br>";
                        echo "<small>La API no devolvió un token válido.</small>";
                        
                    } elseif($error == 'empty') {
                        echo "⚠️ <strong>Campos vacíos</strong><br>";
                        echo "<small>Debes ingresar usuario y contraseña.</small>";
                        
                    } else {
                        echo "❌ <strong>Error desconocido</strong><br>";
                        echo "<small>Código: " . htmlspecialchars($error) . "</small>";
                    }
                ?>
            </div>
        <?php endif; ?>
        
        <?php if(isset($_GET['logout'])): ?>
            <div class="alert alert-success">
                ✅ Sesión cerrada correctamente
            </div>
        <?php endif; ?>
        
        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="usuario">Usuario</label>
                <input 
                    type="text" 
                    id="usuario" 
                    name="usuario" 
             
                    required
                    value="xbkEC1hY4cQ="
                >
            </div>
            
            <div class="form-group">
                <label for="password">Contraseña</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    placeholder="Ingresa tu contraseña"
                    required
                    value="HvVtN74DW8gmCqV3qCaaxA=="
                >
            </div>
            
            <button type="submit" class="btn-login">
                Iniciar Sesión
            </button>
        </form>
        
       
    </div>
</body>
</html>