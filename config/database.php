<?php
/**
 * Configuration de la base de données
 * Aide LGBT Sénégal — Version PRODUCTION AeronFree
 *
 * ⚠️  Si vous voyez "Erreur de connexion", vérifiez DB_HOST ci-dessous.
 *     Dans votre panneau AeronFree → MySQL Databases → notez le "MySQL hostname"
 */

// ============================================================
// BASE DE DONNÉES MySQL — AeronFree
// ============================================================
define('DB_TYPE', 'mysql');

// Hôte MySQL — essayez d'abord 'localhost'
// Si ça échoue, connectez-vous à votre panneau AeronFree,
// allez dans "MySQL Databases" et notez le hostname exact.
define('DB_HOST', 'localhost');

define('DB_NAME', 'mseet_41804748_aidelgbt');
define('DB_USER', 'mseet_41804748');
define('DB_PASS', '1214161820Ben');

// ============================================================
// SQLITE — Uniquement pour Replit (développement local)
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
            $host = defined('DB_HOST') ? DB_HOST : '?';
            $name = defined('DB_NAME') ? DB_NAME : '?';
            die('<h3 style="font-family:sans-serif;color:#c00;padding:2rem;">
                Erreur de connexion à la base de données.<br>
                <small>Hôte : <strong>' . htmlspecialchars($host) . '</strong>
                — Base : <strong>' . htmlspecialchars($name) . '</strong></small><br><br>
                <small style="color:#666;">
                Vérifiez les paramètres dans <code>config/database.php</code><br>
                Assurez-vous que la base de données a été importée via phpMyAdmin.
                </small>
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
