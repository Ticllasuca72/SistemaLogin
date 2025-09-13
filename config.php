<?php
session_start();

// config.php - Configuración de la base de datos
class Database {
    private $host = 'localhost';
    private $port = 3306;
    private $db_name = 'login_system';
    private $username = 'root';
    private $password = 'Termux123.45';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name, 
                                 $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Error de conexión: " . $exception->getMessage();
        }
        return $this->conn;
    }
}


// User.php - Clase para manejo de usuarios
class User {
    private $conn;
    private $table_name = "users";

    public $id;
    public $username;
    public $email;
    public $password;
    public $created_at;
    public $last_login;
    public $is_active;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Crear usuario
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET username=:username, email=:email, password=:password, created_at=:created_at";
        
        $stmt = $this->conn->prepare($query);
        
        // Hash de la contraseña
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);
        $this->created_at = date('Y-m-d H:i:s');
        
        // Bind de parámetros
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        $stmt->bindParam(":created_at", $this->created_at);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    // Verificar credenciales
    public function login($username, $password) {
        $query = "SELECT id, username, email, password, is_active 
                  FROM " . $this->table_name . " 
                  WHERE (username = :username OR email = :username) AND is_active = 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();
        
        $num = $stmt->rowCount();
        
        if($num > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if(password_verify($password, $row['password'])) {
                $this->id = $row['id'];
                $this->username = $row['username'];
                $this->email = $row['email'];
                
                // Actualizar último login
                $this->updateLastLogin();
                
                return true;
            }
        }
        return false;
    }

    // Actualizar último login
    private function updateLastLogin() {
        $query = "UPDATE " . $this->table_name . " 
                  SET last_login = :last_login 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $last_login = date('Y-m-d H:i:s');
        
        $stmt->bindParam(":last_login", $last_login);
        $stmt->bindParam(":id", $this->id);
        
        $stmt->execute();
    }

    // Verificar si el usuario existe
    public function userExists($username, $email) {
        $query = "SELECT id FROM " . $this->table_name . " 
                  WHERE username = :username OR email = :email";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        
        return $stmt->rowCount() > 0;
    }
}

// SessionManager.php - Manejo de sesiones
class SessionManager {
    
    public static function start() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user_id, $username, $email) {
        self::start();
        $_SESSION['user_id'] = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['email'] = $email;
        $_SESSION['logged_in'] = true;
        $_SESSION['login_time'] = time();
        
        // Regenerar ID de sesión por seguridad
        session_regenerate_id(true);
    }

    public static function logout() {
        self::start();
        session_unset();
        session_destroy();
    }

    public static function isLoggedIn() {
        self::start();
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function requireLogin() {
        if (!self::isLoggedIn()) {
            header("Location: login.php");
            exit();
        }
    }

    public static function getUserData() {
        self::start();
        if (self::isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'email' => $_SESSION['email']
            ];
        }
        return null;
    }
}

// Validator.php - Validaciones
class Validator {
    
    public static function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function validateUsername($username) {
        return preg_match('/^[a-zA-Z0-9_]{3,20}$/', $username);
    }

    public static function validatePassword($password) {
        // Mínimo 8 caracteres, al menos una mayúscula, una minúscula y un número
        return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)[a-zA-Z\d@$!%*?&]{8,}$/', $password);
    }

    public static function sanitizeInput($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
}

// login_process.php - Procesamiento del login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    
    $database = new Database();
    $db = $database->getConnection();
    $user = new User($db);
    
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];
    
    if ($_POST['action'] == 'login') {
        
        $username = Validator::sanitizeInput($_POST['username']);
        $password = $_POST['password'];
        
        if (empty($username) || empty($password)) {
            $response['message'] = 'Por favor, completa todos los campos.';
        } else {
            if ($user->login($username, $password)) {
                SessionManager::login($user->id, $user->username, $user->email);
                $response['success'] = true;
                $response['message'] = 'Login exitoso';
                $response['redirect'] = 'dashboard.php';
            } else {
                $response['message'] = 'Credenciales incorrectas.';
            }
        }
        
    } elseif ($_POST['action'] == 'register') {
        
        $username = Validator::sanitizeInput($_POST['username']);
        $email = Validator::sanitizeInput($_POST['email']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        
        // Validaciones
        if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
            $response['message'] = 'Por favor, completa todos los campos.';
        } elseif (!Validator::validateUsername($username)) {
            $response['message'] = 'El nombre de usuario debe tener entre 3-20 caracteres y solo contener letras, números y guiones bajos.';
        } elseif (!Validator::validateEmail($email)) {
            $response['message'] = 'Por favor, ingresa un email válido.';
        } elseif (!Validator::validatePassword($password)) {
            $response['message'] = 'La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula y un número.';
        } elseif ($password !== $confirm_password) {
            $response['message'] = 'Las contraseñas no coinciden.';
        } elseif ($user->userExists($username, $email)) {
            $response['message'] = 'El usuario o email ya existe.';
        } else {
            $user->username = $username;
            $user->email = $email;
            $user->password = $password;
            
            if ($user->create()) {
                $response['success'] = true;
                $response['message'] = 'Usuario registrado exitosamente. Ya puedes iniciar sesión.';
            } else {
                $response['message'] = 'Error al registrar el usuario.';
            }
        }
    }
    
    echo json_encode($response);
    exit();
}

// logout.php - Cerrar sesión
if (isset($_GET['logout'])) {
    SessionManager::logout();
    header("Location: index.php");
    exit();
}
?>