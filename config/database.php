<?php
/**
 * Configuration de la base de données
 * Aide LGBT Sénégal
 *
 * Sur Replit (développement) : DB_TYPE = 'sqlite'
 * Sur AeronFree (production) : DB_TYPE = 'mysql'  ← changer avant l'upload
 */

// ============================================================
// ⚠️  CHANGER 'sqlite' en 'mysql' AVANT D'UPLOADER SUR AERONFREE
// ============================================================
define('DB_TYPE', 'sqlite');

// ============================================================
// CONFIGURATION MYSQL — AeronFree
// Vérifiez le MySQL Host dans votre panneau AeronFree
// ============================================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'mseet_41804748_aidelgbt');
define('DB_USER', 'mseet_41804748');
define('DB_PASS', '1214161820Ben');

// ============================================================
// CONFIGURATION SQLITE — Replit uniquement
// ============================================================
define('DB_SQLITE_PATH', __DIR__ . '/../database.sqlite');

define('OBJECTIF_DEFAULT', 500000);

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        try {
            if (DB_TYPE === 'mysql') {
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
                $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
                ]);
            } else {
                $this->pdo = new PDO('sqlite:' . DB_SQLITE_PATH, null, null, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]);
                $this->pdo->exec("PRAGMA foreign_keys = ON");
                $this->pdo->exec("PRAGMA journal_mode = WAL");
            }
        } catch (PDOException $e) {
            die('<h3 style="font-family:sans-serif;color:#c00;padding:2rem;">
                Erreur de connexion à la base de données.<br>
                <small>Vérifiez les paramètres dans config/database.php</small>
            </h3>');
        }
    }

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getPDO(): PDO {
        return $this->pdo;
    }
}
