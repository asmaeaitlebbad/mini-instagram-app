<?php
declare(strict_types=1);

class Database
{
    private string $host = "127.0.0.1";
    private int $port = 3306;
    private string $db_name = "instaclone";
    private string $username = "root";
    private string $password = "";

    private ?PDO $conn = null;

    public function getConnection(): PDO
    {
        if ($this->conn !== null) {
            return $this->conn;
        }

        try {
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->db_name};charset=utf8mb4";

            $this->conn = new PDO($dsn, $this->username, $this->password, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);

            return $this->conn;
        } catch (PDOException $e) {
            die(
                "Erreur de connexion à la base de données : " . $e->getMessage() .
                "<br><br>✅ Vérifie : (1) MySQL démarré dans XAMPP/WAMP, (2) db 'instaclone' existe, (3) port 3306, (4) user root/mdp."
            );
        }
    }
}