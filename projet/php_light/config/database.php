
<?php
session_start();
class Database {
    private static $host = "localhost";
    private static $dbname = "dataElecEau";
    private static $user = "postgres"; 
    private static $password = "post";
    private static $pdo = null;

    public static function connect() {
        if (self::$pdo === null) {
            try {
                self::$pdo = new PDO("pgsql:host=".self::$host.";dbname=".self::$dbname, self::$user, self::$password);
                self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return self::$pdo;
    }
}
?>
