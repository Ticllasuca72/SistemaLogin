






<?php
session_start();
$username = $_SESSION['username'] ?? 'Usuario';
?>




<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Bienvenido</title>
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
            color: #333;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem 2rem;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #667eea;
        }

        .navbar .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .navbar .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .navbar .user-name {
            font-weight: 600;
            color: #333;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .welcome-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-bottom: 2rem;
            animation: slideUp 0.8s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-card h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .welcome-card p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
            animation: fadeIn 0.8s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
        }

        .stat-card .icon.users {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-card .icon.time {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-card .icon.security {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        }

        .stat-card .icon.activity {
            background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        }

        .stat-card h3 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: #333;
        }

        .stat-card p {
            color: #666;
            font-size: 0.9rem;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .action-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .action-card:hover {
            transform: translateY(-5px);
        }

        .action-card h3 {
            margin-bottom: 1rem;
            color: #333;
        }

        .action-card p {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .current-time {
            position: fixed;
            top: 50%;
            right: 2rem;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 1rem;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
            font-size: 0.9rem;
            color: #666;
        }

        .current-time .time {
            font-size: 1.5rem;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 0.5rem;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
                padding: 1rem;
            }

            .welcome-card {
                padding: 2rem 1rem;
            }

            .welcome-card h1 {
                font-size: 2rem;
            }

            .container {
                padding: 0 1rem;
            }

            .current-time {
                position: static;
                margin: 2rem auto 0;
                width: fit-content;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">SecureLogin Dashboard</div>
        <div class="user-info">
            <div class="user-avatar" id="userAvatar">U</div>
            <span class="user-name" id="userName">Usuario</span>
            <button class="logout-btn" onclick="logout()">Cerrar Sesión</button>
        </div>
    </nav>

    <div class="container">
        <div class="welcome-card">
            <h1>¡Bienvenido!</h1>
            <p id="welcomeMessage">Has iniciado sesión exitosamente en el sistema</p>
            <p><strong>Última conexión:</strong> <span id="loginTime"></span></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="icon users">👤</div>
                <h3>Usuario Activo</h3>
                <p>Sesión iniciada correctamente</p>
            </div>

            <div class="stat-card">
                <div class="icon time">⏰</div>
                <h3 id="sessionTime">00:00:00</h3>
                <p>Tiempo de sesión activa</p>
            </div>

            <div class="stat-card">
                <div class="icon security">🔒</div>
                <h3>Seguro</h3>
                <p>Conexión protegida y encriptada</p>
            </div>

            <div class="stat-card">
                <div class="icon activity">📊</div>
                <h3>En Línea</h3>
                <p>Estado del sistema: Activo</p>
            </div>
        </div>

        <div class="actions-grid">
            <div class="action-card">
                <h3>Panel de Control</h3>
                <p>Accede a todas las funcionalidades del sistema y configura tus preferencias.</p>
                <button class="btn" onclick="alert('Funcionalidad del panel de control')">Acceder</button>
            </div>

            <div class="action-card">
                <h3>Mi Perfil</h3>
                <p>Actualiza tu información personal y configuraciones de cuenta.</p>
                <button class="btn" onclick="alert('Funcionalidad de perfil de usuario')">Ver Perfil</button>
            </div>

            <div class="action-card">
                <h3>Configuración</h3>
                <p>Personaliza tu experiencia y ajusta las configuraciones del sistema.</p>
                <button class="btn" onclick="alert('Funcionalidad de configuración')">Configurar</button>
            </div>

            <div class="action-card">
                <h3>Soporte</h3>
                <p>¿Necesitas ayuda? Contacta con nuestro equipo de soporte técnico.</p>
                <button class="btn" onclick="alert('Funcionalidad de soporte')">Contactar</button>
            </div>
        </div>
    </div>

    <div class="current-time">
        <div class="time" id="currentTime">00:00:00</div>
        <div id="currentDate">Fecha</div>
    </div>

    <script>
        // Simulación de datos de usuario (en un entorno real vendrían del servidor)
        const userData = {
        username: '<?php echo addslashes($username); ?>',
        email: '<?php echo addslashes($_SESSION['email'] ?? ''); ?>',
        loginTime: '<?php echo $_SESSION['last_login'] ?? date("d/m/Y H:i:s"); ?>'
    };

        let sessionStartTime = new Date();

        // Inicializar página
        function initializePage() {
            // Mostrar datos del usuario
            document.getElementById('userName').textContent = userData.username;
            document.getElementById('userAvatar').textContent = userData.username.charAt(0).toUpperCase();
            document.getElementById('welcomeMessage').textContent = `¡Hola ${userData.username}! Has iniciado sesión exitosamente`;
            document.getElementById('loginTime').textContent = userData.loginTime;

            // Actualizar tiempo en tiempo real
            updateTime();
            setInterval(updateTime, 1000);

            // Actualizar tiempo de sesión
            updateSessionTime();
            setInterval(updateSessionTime, 1000);
        }

        // Actualizar hora actual
        function updateTime() {
            const now = new Date();
            const timeString = now.toLocaleTimeString('es-ES');
            const dateString = now.toLocaleDateString('es-ES', { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });

            document.getElementById('currentTime').textContent = timeString;
            document.getElementById('currentDate').textContent = dateString;
        }

        // Actualizar tiempo de sesión
        function updateSessionTime() {
            const now = new Date();
            const diff = now - sessionStartTime;
            
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            const seconds = Math.floor((diff % (1000 * 60)) / 1000);

            const timeString = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
            document.getElementById('sessionTime').textContent = timeString;
        }

        // Cerrar sesión
        function logout() {
            if (confirm('¿Estás seguro que deseas cerrar sesión?')) {
                // En un entorno real, aquí harías una llamada al servidor
                alert('Cerrando sesión...');
                // window.location.href = 'index.php?logout=1';
                
                // Para la demostración, simular redirect
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }
        }

        // Función para simular carga de datos del servidor
        function loadUserData() {
            // En un entorno real, aquí harías una llamada AJAX al servidor
            // para obtener los datos del usuario desde la sesión PHP
            /*
            fetch('get_user_data.php')
                .then(response => response.json())
                .then(data => {
                    userData.username = data.username;
                    userData.email = data.email;
                    userData.loginTime = data.last_login;
                    initializePage();
                })
                .catch(error => {
                    console.error('Error loading user data:', error);
                });
            */
        }

        // Inicializar cuando la página cargue
        document.addEventListener('DOMContentLoaded', initializePage);

        // Prevenir que el usuario regrese con el botón del navegador después del logout
        window.history.pushState(null, "", window.location.href);
        window.onpopstate = function() {
            window.history.pushState(null, "", window.location.href);
        };
    </script>




</body>
</html>




