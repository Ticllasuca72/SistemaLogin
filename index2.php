
<?php
session_start();

// Configuración de la base de datos (ajusta estos valores)
$config = [
    'db_host' => 'localhost',
    'db_name' => 'empresa_db',
    'db_user' => 'root',
    'db_pass' => '',
    'demo_email' => 'admin@empresa.com',
    'demo_password' => '123456'
];

$message = '';
$message_type = '';

// Procesar el formulario de login
if ($_POST) {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);
    
    // Validaciones
    $errors = [];
    
    if (empty($email)) {
        $errors['email'] = 'El correo electrónico es requerido';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Ingrese un correo electrónico válido';
    }
    
    if (empty($password)) {
        $errors['password'] = 'La contraseña es requerida';
    } elseif (strlen($password) < 6) {
        $errors['password'] = 'La contraseña debe tener al menos 6 caracteres';
    }
    
    // Si no hay errores, procesar login
    if (empty($errors)) {
        // Demo de autenticación (reemplaza con tu lógica de BD)
        if ($email === $config['demo_email'] && $password === $config['demo_password']) {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_email'] = $email;
            $_SESSION['login_time'] = time();
            
            if ($remember) {
                setcookie('remember_user', base64_encode($email), time() + (30 * 24 * 60 * 60), '/');
            }
            
            $message = '¡Fantástico! Bienvenido de vuelta';
            $message_type = 'success';
            
            // Redireccionar después de 2 segundos
            header("refresh:2;url=dashboard.php");
        } else {
            $message = 'Credenciales incorrectas. ¡Inténtelo de nuevo!';
            $message_type = 'error';
        }
    } else {
        $message = '¡Oops! Por favor, corrija los errores en el formulario';
        $message_type = 'error';
    }
}

// Verificar si ya está logueado
if (isset($_SESSION['user_id'])) {
    // Opcional: redireccionar si ya está logueado
    // header('Location: dashboard.php');
    // exit;
}

// Recuperar email si existe cookie
$remembered_email = '';
if (isset($_COOKIE['remember_user'])) {
    $remembered_email = base64_decode($_COOKIE['remember_user']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Empresarial - Login Profesional</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Fondo animado con gradientes */
        .background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #f5576c 75%, #4facfe 100%);
            background-size: 400% 400%;
            animation: gradientShift 15s ease infinite;
            z-index: -2;
        }
        
        /* Partículas flotantes */
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }
        
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255, 255, 255, 0.6);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }
        
        /* Cursor personalizado */
        .cursor-trail {
            position: fixed;
            width: 20px;
            height: 20px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.8), transparent);
            border-radius: 50%;
            pointer-events: none;
            z-index: 1000;
            transition: all 0.1s ease;
        }
        
        /* Contenedor principal */
        .container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            z-index: 10;
        }
        
        /* Header con efectos */
        .header {
            text-align: center;
            margin-bottom: 40px;
        }
        
        .logo-container {
            position: relative;
            display: inline-block;
            margin-bottom: 20px;
        }
        
        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1, #96ceb4);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            animation: logoGlow 3s ease-in-out infinite;
            box-shadow: 0 0 30px rgba(255, 255, 255, 0.3);
        }
        
        .logo i {
            font-size: 32px;
            color: white;
        }
        
        .star {
            position: absolute;
            top: -5px;
            right: -5px;
            color: #ffd700;
            font-size: 20px;
            animation: spin 3s linear infinite;
        }
        
        .title {
            font-size: 2.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4, #45b7d1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
            animation: textGlow 2s ease-in-out infinite alternate;
        }
        
        .subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1.1rem;
            font-weight: 500;
        }
        
        /* Formulario con glassmorphism */
        .form-container {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 25px;
            padding: 40px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 450px;
            position: relative;
            overflow: hidden;
        }
        
        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent);
            animation: shimmer 3s infinite;
        }
        
        /* Campos del formulario */
        .form-group {
            margin-bottom: 25px;
            position: relative;
        }
        
        .form-label {
            display: block;
            color: white;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
        
        .form-input {
            width: 100%;
            padding: 15px 20px 15px 50px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }
        
        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.7);
        }
        
        .form-input:focus {
            outline: none;
            border-color: #4ecdc4;
            box-shadow: 0 0 20px rgba(78, 205, 196, 0.3);
            transform: translateY(-2px);
        }
        
        .form-input.error {
            border-color: #ff6b6b;
            box-shadow: 0 0 20px rgba(255, 107, 107, 0.3);
        }
        
        .input-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 18px;
        }
        
        .toggle-password {
            position: absolute;
            right: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            cursor: pointer;
            font-size: 18px;
            transition: color 0.3s ease;
        }
        
        .toggle-password:hover {
            color: #4ecdc4;
        }
        
        .error-message {
            color: #ff6b6b;
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            font-weight: 500;
        }
        
        .error-message i {
            margin-right: 5px;
            animation: pulse 1s infinite;
        }
        
        /* Opciones adicionales */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .checkbox-container {
            display: flex;
            align-items: center;
        }
        
        .checkbox-container input[type="checkbox"] {
            margin-right: 8px;
            transform: scale(1.2);
        }
        
        .checkbox-container label {
            color: white;
            font-size: 0.9rem;
        }
        
        .forgot-password {
            color: #4ecdc4;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.9rem;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #ff6b6b;
            text-decoration: underline;
        }
        
        /* Botón de envío */
        .submit-btn {
            width: 100%;
            padding: 18px;
            border: none;
            border-radius: 15px;
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            color: white;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }
        
        .submit-btn:active {
            transform: translateY(-1px);
        }
        
        .submit-btn.loading {
            background: linear-gradient(45deg, #999, #666);
            cursor: not-allowed;
        }
        
        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .submit-btn:hover::before {
            left: 100%;
        }
        
        /* Información de demo */
        .demo-info {
            margin-top: 30px;
            padding: 20px;
            background: linear-gradient(45deg, rgba(78, 205, 196, 0.2), rgba(69, 183, 209, 0.2));
            border-radius: 15px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
        }
        
        .demo-info h4 {
            color: #4ecdc4;
            margin-bottom: 10px;
            font-size: 1rem;
        }
        
        .demo-info code {
            background: rgba(255, 255, 255, 0.2);
            padding: 4px 8px;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            color: white;
        }
        
        /* Alertas */
        .alert {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 20px 25px;
            border-radius: 15px;
            color: white;
            font-weight: bold;
            z-index: 1000;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            animation: slideIn 0.5s ease-out;
            max-width: 400px;
        }
        
        .alert.success {
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
        }
        
        .alert.error {
            background: linear-gradient(45deg, #ff6b6b, #ee5a6f);
        }
        
        .alert.warning {
            background: linear-gradient(45deg, #feca57, #ff9ff3);
        }
        
        .alert-close {
            position: absolute;
            top: 10px;
            right: 15px;
            background: none;
            border: none;
            color: white;
            font-size: 18px;
            cursor: pointer;
            opacity: 0.7;
        }
        
        .alert-close:hover {
            opacity: 1;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.9rem;
        }
        
        /* Diálogo de éxito */
        .success-dialog {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            backdrop-filter: blur(5px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 2000;
            animation: fadeIn 0.3s ease-out;
        }
        
        .dialog-content {
            background: white;
            padding: 40px;
            border-radius: 25px;
            text-align: center;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: scaleIn 0.5s ease-out;
        }
        
        .dialog-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(45deg, #4ecdc4, #44a08d);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            position: relative;
        }
        
        .dialog-icon i {
            font-size: 32px;
            color: white;
            animation: bounce 1s infinite;
        }
        
        .sparkle {
            position: absolute;
            top: -10px;
            right: -10px;
            color: #ffd700;
            font-size: 24px;
            animation: spin 2s linear infinite;
        }
        
        .dialog-buttons {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }
        
        .dialog-btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 10px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .dialog-btn.secondary {
            background: #6c757d;
            color: white;
        }
        
        .dialog-btn.primary {
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            color: white;
        }
        
        .dialog-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        /* Animaciones */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); opacity: 1; }
            50% { transform: translateY(-20px) rotate(180deg); opacity: 0.5; }
        }
        
        @keyframes logoGlow {
            0%, 100% { box-shadow: 0 0 30px rgba(255, 255, 255, 0.3); }
            50% { box-shadow: 0 0 50px rgba(255, 255, 255, 0.6); }
        }
        
        @keyframes textGlow {
            0% { text-shadow: 0 0 10px rgba(255, 255, 255, 0.5); }
            100% { text-shadow: 0 0 20px rgba(255, 255, 255, 0.8); }
        }
        
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        
        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }
        
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes scaleIn {
            from { transform: scale(0.5) rotate(-10deg); opacity: 0; }
            to { transform: scale(1) rotate(0deg); opacity: 1; }
        }
        
        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }
        
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        
        /* Responsive Design */
        @media (max-width: 768px) {
            .title { font-size: 2rem; }
            .form-container { padding: 25px; margin: 10px; }
            .form-options { flex-direction: column; gap: 15px; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <!-- Fondo animado -->
    <div class="background"></div>
    
    <!-- Partículas flotantes -->
    <div class="particles" id="particles"></div>
    
    <!-- Cursor personalizado -->
    <div class="cursor-trail" id="cursorTrail"></div>
    
    <!-- Alerta -->
    <?php if ($message): ?>
    <div class="alert <?php echo $message_type; ?>" id="alert">
        <i class="fas <?php echo $message_type === 'success' ? 'fa-check-circle' : ($message_type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'); ?>"></i>
        <?php echo htmlspecialchars($message); ?>
        <button class="alert-close" onclick="closeAlert()">&times;</button>
    </div>
    <?php endif; ?>
    
    <!-- Diálogo de éxito -->
    <?php if ($message_type === 'success'): ?>
    <div class="success-dialog" id="successDialog">
        <div class="dialog-content">
            <div class="dialog-icon">
                <i class="fas fa-check"></i>
                <i class="fas fa-sparkles sparkle"></i>
            </div>
            <h3 style="color: #333; font-size: 1.5rem; margin-bottom: 10px;">¡Acceso Concedido!</h3>
            <p style="color: #666; margin-bottom: 20px;">Bienvenido al futuro. Su sesión ha sido iniciada con éxito.</p>
            <div class="dialog-buttons">
                <button class="dialog-btn secondary" onclick="closeDialog()">Cerrar</button>
                <button class="dialog-btn primary" onclick="continueToPanel()">Continuar ✨</button>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Contenedor principal -->
    <div class="container">
        <div style="width: 100%; max-width: 450px;">
            <!-- Header -->
            <div class="header">
                <div class="logo-container">
                    <div class="logo">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <i class="fas fa-star star"></i>
                </div>
                <h1 class="title">Portal Empresarial</h1>
                <p class="subtitle">Acceso Seguro y Profesional</p>
            </div>
            
            <!-- Formulario -->
            <div class="form-container">
                <form method="POST" id="loginForm">
                    <!-- Campo Email -->
                    <div class="form-group">
                        <label class="form-label">📧 Correo Electrónico</label>
                        <div style="position: relative;">
                            <i class="fas fa-envelope input-icon"></i>
                            <input 
                                type="email" 
                                name="email" 
                                class="form-input <?php echo isset($errors['email']) ? 'error' : ''; ?>"
                                placeholder="tu@empresa.com"
                                value="<?php echo htmlspecialchars($remembered_email ?: $_POST['email'] ?? ''); ?>"
                                required
                            >
                        </div>
                        <?php if (isset($errors['email'])): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo htmlspecialchars($errors['email']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Campo Contraseña -->
                    <div class="form-group">
                        <label class="form-label">🔐 Contraseña</label>
                        <div style="position: relative;">
                            <i class="fas fa-lock input-icon"></i>
                            <input 
                                type="password" 
                                name="password" 
                                id="password"
                                class="form-input <?php echo isset($errors['password']) ? 'error' : ''; ?>"
                                placeholder="Tu contraseña secreta"
                                required
                            >
                            <i class="fas fa-eye toggle-password" id="togglePassword" onclick="togglePasswordVisibility()"></i>
                        </div>
                        <?php if (isset($errors['password'])): ?>
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            <?php echo htmlspecialchars($errors['password']); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Opciones adicionales -->
                    <div class="form-options">
                        <div class="checkbox-container">
                            <input type="checkbox" name="remember" id="remember" <?php echo isset($_POST['remember']) ? 'checked' : ''; ?>>
                            <label for="remember">💫 Recordar sesión</label>
                        </div>
                        <a href="#" class="forgot-password" onclick="showForgotPassword()">¿Olvidó su contraseña?</a>
                    </div>
                    
                    <!-- Botón de envío -->
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <span id="btnText">🚀 Iniciar Sesión</span>
                        <span id="btnLoading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> 🔍 Verificando credenciales...
                        </span>
                    </button>
                </form>
                
                <!-- Información de demo -->
                <div class="demo-info">
                    <h4>🎯 Credenciales de Demo:</h4>
                    <p style="color: white; margin: 10px 0;">
                        📧 Email: <code><?php echo $config['demo_email']; ?></code><br>
                        🔐 Contraseña: <code><?php echo $config['demo_password']; ?></code>
                    </p>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="footer">
                <p>Hecho con ❤️ para tu empresa • Seguro y Confiable</p>
            </div>
        </div>
    </div>
    
    <script>
        // Variables globales
        let particles = [];
        let mouseX = 0, mouseY = 0;
        
        // Inicializar cuando se carga la página
        document.addEventListener('DOMContentLoaded', function() {
            createParticles();
            initCursorTrail();
            initFormAnimation();
            
            // Auto-cerrar alerta después de 5 segundos
            const alert = document.getElementById('alert');
            if (alert) {
                setTimeout(() => {
                    alert.style.animation = 'slideIn 0.5s ease-out reverse';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            }
        });
        
        // Crear partículas flotantes
        function createParticles() {
            const particleContainer = document.getElementById('particles');
            const numParticles = 25;
            
            for (let i = 0; i < numParticles; i++) {
                const particle = document.createElement('div');
                particle.className = 'particle';
                particle.style.left = Math.random() * 100 + '%';
                particle.style.top = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 5 + 's';
                particle.style.animationDuration = (3 + Math.random() * 4) + 's';
                particleContainer.appendChild(particle);
            }
        }
        
        // Inicializar rastro del cursor
        function initCursorTrail() {
            const cursorTrail = document.getElementById('cursorTrail');
            
            document.addEventListener('mousemove', function(e) {
                mouseX = e.clientX;
                mouseY = e.clientY;
                
                cursorTrail.style.left = (mouseX - 10) + 'px';
                cursorTrail.style.top = (mouseY - 10) + 'px';
            });
        }
        
        // Animación del formulario
        function initFormAnimation() {
            const inputs = document.querySelectorAll('.form-input');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
        }
        
        // Toggle visibilidad de contraseña
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePassword');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
        
        // Manejar envío del formulario
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnLoading = document.getElementById('btnLoading');
            
            // Mostrar estado de carga
            submitBtn.classList