<?php
require_once 'config.php';

$database = new Database();
$conn = $database->getConnection();

if ($conn) {
    echo "Conexión exitosa";
} else {
    echo "Error en la conexión";
}
