<?php

class Database {
    private $host;
    private $db_name;
    private $username;
    private $password;
    private $charset;
    private $conn;

    public function __construct() {
        // Leemos el archivo de configuración que creamos en la carpeta config
        $config = require __DIR__ . '/../../config/database.php';
        
        $this->host = $config['host'];
        $this->db_name = $config['db_name'];
        $this->username = $config['user'];
        $this->password = $config['password'];
        $this->charset = $config['charset'];
    }

    // Esta función es la que llamaremos cuando queramos conectarnos a la base de datos
    public function getConnection() {
        $this->conn = null;

        try {
            // Preparamos el "camino" (DSN - Data Source Name)
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=" . $this->charset;
            
            // Opciones de seguridad y formato de respuesta
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Muestra errores si algo falla
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Devuelve los datos como arreglos simples
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Mayor seguridad
            ];
            
            // Intentamos hacer la conexión
            $this->conn = new PDO($dsn, $this->username, $this->password, $opciones);
            
        } catch(PDOException $exception) {
            // Si algo falla, mostramos el error
            echo "Error de conexión: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
?>