
<?php
session_start();

// Limpia todas las variables de sesión
$_SESSION = [];

// Destruye la sesión
session_destroy();

// Opcional: borrar la cookie de sesión (si usas cookies para la sesión)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Redirige al login u otra página
header("Location: login.php");
exit;
?>
