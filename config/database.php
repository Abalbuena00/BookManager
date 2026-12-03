
<?php

class Database
{
    private $host;
    private $dbname;
    private $user;
    private $password;
    private $conn;

    public function __construct()
    {
        $config = require __DIR__ . '/credentials.php';

        $this->host = $config['host'];
        $this->dbname = $config['dbname'];
        $this->user = $config['user'];
        $this->password = $config['password'];
    }

    public function getConnection()
    {
        try {

            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->user,
                $this->password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->conn->setAttribute(
                PDO::ATTR_EMULATE_PREPARES,
                false
            );

            return $this->conn;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            die("Error de conexión a la base de datos.");
        }
    }
}

?>