<?php
/**
 * Clase Database: crea y entrega la conexión PDO.
 * Al desplegar en InfinityFree solo se cambian las 4 propiedades de abajo.
 */
class Database
{
    // --- Credenciales (Laragon por defecto) ---
    private string $host   = 'localhost';
    private string $dbname = 'dblibreria';
    private string $user   = 'root';
    private string $pass   = '';

    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->user, $this->pass, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false, // sentencias preparadas reales
                ]);
            } catch (PDOException $e) {
                die('No se pudo conectar a la base de datos. Revisa config/database.php');
            }
        }
        return $this->conn;
    }
}
