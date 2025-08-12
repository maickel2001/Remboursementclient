<?php
// Configuration de la base de données MySQL pour Hostinger
define('DB_HOST', 'localhost');
define('DB_NAME', 'u634930929_in');
define('DB_USER', 'u634930929_in');
define('DB_PASS', 'Ino1234@');
define('DB_CHARSET', 'utf8mb4');

// Variable globale pour la connexion PDO
$pdo = null;

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch(PDOException $e) {
    // En mode développement, on peut afficher l'erreur
    if (defined('DEVELOPMENT_MODE') && DEVELOPMENT_MODE) {
        die("Erreur de connexion à la base de données: " . $e->getMessage());
    } else {
        // En production, on affiche un message générique
        die("Erreur de connexion à la base de données. Veuillez contacter l'administrateur.");
    }
}

// Fonction pour vérifier si la base de données est accessible
function isDatabaseConnected() {
    global $pdo;
    return $pdo !== null;
}
?>
