<?php
// Configuration principale de RemboursePRO
// Modifiez ces valeurs selon votre environnement

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'u634930929_in');
define('DB_USER', 'u634930929_in');
define('DB_PASS', 'Ino1234@');
define('DB_CHARSET', 'utf8mb4');

// Configuration du site
define('SITE_NAME', 'RemboursePRO');
define('SITE_URL', 'https://lightsalmon-ostrich-989574.hostingersite.com/');
define('SITE_EMAIL', 'contact@votre-domaine.com');

// Configuration des emails
define('MAIL_FROM', 'noreply@votre-domaine.com');
define('MAIL_FROM_NAME', 'RemboursePRO');

// Configuration de sécurité
define('SESSION_TIMEOUT', 3600); // 1 heure
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOGIN_TIMEOUT', 900); // 15 minutes

// Configuration des uploads
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif']);
define('UPLOAD_DIR', 'assets/images/profiles/');

// Configuration des remboursements
define('MIN_AMOUNT', 0.01);
define('MAX_AMOUNT', 999999.99);

// Mode debug (à mettre à false en production)
define('DEBUG_MODE', false);

// Timezone
date_default_timezone_set('Europe/Paris');

// Configuration des erreurs
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Configuration des sessions
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
ini_set('session.use_strict_mode', 1);
ini_set('session.cookie_samesite', 'Strict');

// Fonctions utilitaires de configuration
function getConfig($key, $default = null) {
    return defined($key) ? constant($key) : $default;
}

function isProduction() {
    return !DEBUG_MODE;
}

function isLocalhost() {
    return in_array($_SERVER['HTTP_HOST'] ?? '', ['localhost', '127.0.0.1', '::1']);
}

// Configuration automatique selon l'environnement
if (isLocalhost()) {
    // Configuration locale
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'remboursepro_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    define('DEBUG_MODE', true);
} else {
    // Configuration production - à modifier selon votre hébergeur
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'remboursepro_db');
    define('DB_USER', 'your_production_username');
    define('DB_PASS', 'your_production_password');
    define('DEBUG_MODE', false);
}
?>
