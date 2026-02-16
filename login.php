<?php
session_start();

// Verificar que se envió el formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit();
}

// Obtener datos del formulario
$usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validar que no estén vacíos
if (empty($usuario) || empty($password)) {
    header('Location: index.php?error=empty');
    exit();
}

// Configuración de la API
$api_url = 'http://181.115.203.194:7062/api/Login/Autenticar';

// Preparar los datos para enviar a la API
$data = array(
    'weB_IDUSER' => 0,
    'iD_AGENDA' => 0,
    'weB_LOGUIN' => $usuario,
    'weB_PASWD' => $password,
    'weB_NOMBRES_USER' => 'string',
    'iD_ALMACEN' => 0,
    'weB_CLI_VVDD' => 'V',
    'weB_ESTADO' => 'string'
);

// Convertir los datos a JSON
$json_data = json_encode($data);

// Inicializar cURL
$ch = curl_init($api_url);

// Configurar opciones de cURL
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $json_data);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json',
    'accept: */*'
));

// Desactivar verificación SSL (solo para desarrollo)
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

// Timeout de 10 segundos para detectar si la API está caída
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);

// Ejecutar la petición
$response = curl_exec($ch);

// ============================================
// VERIFICAR SI LA API ESTÁ CAÍDA O NO RESPONDE
// ============================================
if (curl_errno($ch)) {
    $error_msg = curl_error($ch);
    curl_close($ch);
    
    // Log del error para debugging
    error_log("❌ API CAÍDA - Error: " . $error_msg);
    
    // Redirigir con error de que la API no está disponible
    header('Location: index.php?error=api_caida');
    exit();
}

// Obtener código de respuesta HTTP
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// ============================================
// VERIFICAR SI LA API RESPONDIÓ CORRECTAMENTE
// ============================================
if ($http_code != 200) {
    // La API respondió pero con un código de error
    error_log("❌ API ERROR - Código HTTP: " . $http_code);
    header('Location: index.php?error=api_error&code=' . $http_code);
    exit();
}

// Decodificar la respuesta JSON
$response_data = json_decode($response, true);

// ============================================
// VERIFICAR SI EL JSON ES VÁLIDO
// ============================================
if ($response_data === null) {
    error_log("❌ API ERROR - Respuesta no es JSON válido");
    header('Location: index.php?error=api_invalida');
    exit();
}

// ============================================
// VERIFICAR SI EL LOGIN FUE EXITOSO
// ============================================
if (isset($response_data['resultado']) && $response_data['resultado'] === true) {
    
    // ✅ LOGIN EXITOSO
    // Verificar que el token exista en la respuesta
    if (!isset($response_data['token']) || empty($response_data['token'])) {
        error_log("❌ API ERROR - No devolvió token");
        header('Location: index.php?error=sin_token');
        exit();
    }
    
    // Limpiar cualquier sesión anterior
    session_destroy();
    session_start();
    
    // Guardar datos del usuario actual en la sesión
    $_SESSION['logueado'] = true;
    $_SESSION['token'] = $response_data['token'];
    $_SESSION['refreshToken'] = isset($response_data['refreshToken']) ? $response_data['refreshToken'] : '';
    $_SESSION['msg'] = isset($response_data['msg']) ? $response_data['msg'] : 'Login exitoso';
    $_SESSION['usuario'] = $usuario;
    $_SESSION['hora_login'] = date('Y-m-d H:i:s');
    $_SESSION['resultado'] = true;
    
    // Log de éxito (opcional)
    error_log("✅ LOGIN EXITOSO - Usuario: " . $usuario);
    
    // Redirigir al dashboard
    header('Location: dashboard.php');
    exit();
    
} else {
    // ❌ CREDENCIALES INCORRECTAS
    // El usuario o contraseña no son válidos
    $mensaje_error = isset($response_data['msg']) ? $response_data['msg'] : 'Credenciales inválidas';
    error_log("❌ LOGIN FALLIDO - Usuario: " . $usuario . " - Mensaje: " . $mensaje_error);
    
    header('Location: index.php?error=credenciales_invalidas');
    exit();
}
?>