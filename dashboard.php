<?php
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['logueado']) || $_SESSION['logueado'] !== true) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sesión Activa</title>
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
            padding: 20px;
        }
        
        .dashboard-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #333;
            font-size: 24px;
        }
        
        .btn-logout {
            padding: 10px 20px;
            background: #dc3545;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.3s;
        }
        
        .btn-logout:hover {
            background: #c82333;
        }
        
        .success-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            margin-bottom: 20px;
        }
        
        .success-icon {
            text-align: center;
            font-size: 60px;
            margin-bottom: 20px;
        }
        
        .success-title {
            text-align: center;
            color: #28a745;
            font-size: 24px;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        .info-section {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .info-section h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 10px;
        }
        
        .info-item {
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        
        .info-item label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .info-item .value {
            color: #333;
            font-size: 14px;
            word-break: break-all;
            font-family: 'Courier New', monospace;
            background: white;
            padding: 10px;
            border-radius: 3px;
            margin-top: 5px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            background: #28a745;
            color: white;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .resultado-true {
            color: #28a745;
            font-weight: bold;
            font-size: 18px;
        }
        
        @media (max-width: 600px) {
            .header {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <div class="header">
            <h1>🎯 Dashboard</h1>
            <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
        </div>
        
        <div class="success-card">
            <div class="success-icon">✅</div>
            <div class="success-title">¡Login Exitoso!</div>
            <div style="text-align: center;">
                <span class="status-badge">SESIÓN ACTIVA</span>
            </div>
        </div>
        
        <div class="info-section">
            <h2>📊 Información de la Sesión</h2>
            
            <div class="info-item">
                <label>👤 Usuario:</label>
                <div class="value"><?php echo htmlspecialchars($_SESSION['usuario']); ?></div>
            </div>
            
            <div class="info-item">
                <label>✅ Resultado de la API:</label>
                <div class="value resultado-true">
                    <?php echo isset($_SESSION['resultado']) && $_SESSION['resultado'] === true ? 'true' : 'false'; ?>
                </div>
                <small style="color: #28a745; font-weight: bold; margin-top: 10px; display: block;">
                    ✓ La API verificó tus credenciales y devolvió resultado: true
                </small>
            </div>
            
            <div class="info-item">
                <label>🔑 Token de Acceso:</label>
                <div class="value"><?php echo htmlspecialchars($_SESSION['token']); ?></div>
            </div>
            
            <div class="info-item">
                <label>🔄 Refresh Token:</label>
                <div class="value"><?php echo htmlspecialchars($_SESSION['refreshToken']); ?></div>
            </div>
            
            <div class="info-item">
                <label>💬 Mensaje:</label>
                <div class="value"><?php echo htmlspecialchars($_SESSION['msg']); ?></div>
            </div>
            
            <div class="info-item">
                <label>⏰ Hora de Login:</label>
                <div class="value"><?php echo htmlspecialchars($_SESSION['hora_login']); ?></div>
            </div>
        </div>
    </div>
</body>
</html>