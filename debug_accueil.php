<?php
// Fichier de diagnostic pour l'accueil RemboursePRO
// À supprimer après résolution des problèmes

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Diagnostic Accueil - RemboursePRO</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f9fa; }
        .container { max-width: 1200px; margin: 0 auto; }
        .card { background: white; border-radius: 10px; padding: 20px; margin: 20px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { border-left: 4px solid #28a745; }
        .error { border-left: 4px solid #dc3545; }
        .warning { border-left: 4px solid #ffc107; }
        .info { border-left: 4px solid #17a2b8; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 5px; }
        .btn:hover { background: #0056b3; }
        .code { background: #f8f9fa; padding: 10px; border-radius: 5px; font-family: monospace; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
    <div class='container'>
        <h1>🔍 Diagnostic de l'Accueil RemboursePRO</h1>
        <p>Ce fichier vous aide à identifier les problèmes d'affichage de votre page d'accueil.</p>";

// 1. Vérification PHP
echo "<div class='card info'>
    <h3>1. Vérification PHP</h3>
    <table>
        <tr><th>Élément</th><th>Valeur</th><th>Statut</th></tr>
        <tr><td>Version PHP</td><td>" . phpversion() . "</td><td>" . (version_compare(PHP_VERSION, '7.4.0') >= 0 ? "✅ OK" : "❌ Version trop ancienne") . "</td></tr>
        <tr><td>Affichage des erreurs</td><td>" . (ini_get('display_errors') ? "Activé" : "Désactivé") . "</td><td>" . (ini_get('display_errors') ? "✅ OK" : "⚠️ Désactivé") . "</td></tr>
        <tr><td>Rapport d'erreurs</td><td>" . error_reporting() . "</td><td>✅ OK</td></tr>
    </table>
</div>";

// 2. Vérification des fichiers
echo "<div class='card info'>
    <h3>2. Vérification des Fichiers</h3>";

$files_to_check = [
    'index.php' => 'Page d\'accueil principale',
    'assets/css/style.css' => 'Fichier CSS personnalisé',
    'assets/js/main.js' => 'Fichier JavaScript principal',
    'login.php' => 'Page de connexion',
    'register.php' => 'Page d\'inscription'
];

echo "<table>
    <tr><th>Fichier</th><th>Description</th><th>Existe</th><th>Lisible</th><th>Statut</th></tr>";

foreach ($files_to_check as $file => $description) {
    $exists = file_exists($file);
    $readable = is_readable($file);
    $status = $exists && $readable ? "✅ OK" : "❌ Problème";
    
    echo "<tr>
        <td><code>$file</code></td>
        <td>$description</td>
        <td>" . ($exists ? "Oui" : "Non") . "</td>
        <td>" . ($readable ? "Oui" : "Non") . "</td>
        <td>$status</td>
    </tr>";
}

echo "</table></div>";

// 3. Test de l'index.php
echo "<div class='card info'>
    <h3>3. Test de l'index.php</h3>";

if (file_exists('index.php')) {
    $content = file_get_contents('index.php');
    
    // Vérifications de base
    $checks = [
        'DOCTYPE HTML' => strpos($content, '<!DOCTYPE html>') !== false,
        'Balise HTML' => strpos($content, '<html') !== false,
        'Balise HEAD' => strpos($content, '<head>') !== false,
        'Balise BODY' => strpos($content, '<body>') !== false,
        'Bootstrap CSS' => strpos($content, 'bootstrap.min.css') !== false,
        'Bootstrap JS' => strpos($content, 'bootstrap.bundle.min.js') !== false,
        'CSS personnalisé' => strpos($content, 'style.css') !== false,
        'Section Hero' => strpos($content, 'hero-section') !== false,
        'Section Services' => strpos($content, 'services') !== false,
        'Section Calculateur' => strpos($content, 'calculateur') !== false
    ];
    
    echo "<table>
        <tr><th>Élément</th><th>Présent</th><th>Statut</th></tr>";
    
    foreach ($checks as $element => $present) {
        echo "<tr>
            <td>$element</td>
            <td>" . ($present ? "Oui" : "Non") . "</td>
            <td>" . ($present ? "✅ OK" : "❌ Manquant") . "</td>
        </tr>";
    }
    
    echo "</table>";
    
    // Vérification des erreurs PHP potentielles
    if (strpos($content, '<?php') !== false) {
        echo "<div class='warning'>
            <strong>⚠️ Attention :</strong> Le fichier contient du code PHP. Assurez-vous que votre serveur supporte PHP.
        </div>";
    }
    
} else {
    echo "<div class='error'>
        <strong>❌ Erreur :</strong> Le fichier index.php n'existe pas !
    </div>";
}

echo "</div>";

// 4. Test du CSS
echo "<div class='card info'>
    <h3>4. Test du CSS</h3>";

if (file_exists('assets/css/style.css')) {
    $css_content = file_get_contents('assets/css/style.css');
    
    $css_checks = [
        'Variables CSS' => strpos($css_content, ':root') !== false,
        'Styles de base' => strpos($css_content, 'body') !== false,
        'Navigation' => strpos($css_content, '.navbar') !== false,
        'Section Hero' => strpos($css_content, '.hero-section') !== false,
        'Cartes de service' => strpos($css_content, '.service-card') !== false,
        'Responsive' => strpos($css_content, '@media') !== false
    ];
    
    echo "<table>
        <tr><th>Élément CSS</th><th>Présent</th><th>Statut</th></tr>";
    
    foreach ($css_checks as $element => $present) {
        echo "<tr>
            <td>$element</td>
            <td>" . ($present ? "Oui" : "Non") . "</td>
            <td>" . ($present ? "✅ OK" : "❌ Manquant") . "</td>
        </tr>";
    }
    
    echo "</table>";
    
} else {
    echo "<div class='error'>
        <strong>❌ Erreur :</strong> Le fichier CSS n'existe pas !
    </div>";
}

echo "</div>";

// 5. Recommandations
echo "<div class='card success'>
    <h3>5. Recommandations</h3>
    <ol>
        <li><strong>Vérifiez votre serveur web :</strong> Assurez-vous qu'il supporte PHP et qu'il est configuré correctement</li>
        <li><strong>Vérifiez les permissions :</strong> Les fichiers doivent être lisibles par le serveur web</li>
        <li><strong>Vérifiez la configuration PHP :</strong> Assurez-vous que PHP est activé et configuré</li>
        <li><strong>Vérifiez les logs d'erreur :</strong> Consultez les logs de votre serveur web et de PHP</li>
        <li><strong>Testez en local :</strong> Essayez d'abord sur un serveur local (XAMPP, WAMP, etc.)</li>
    </ol>
</div>";

// 6. Actions de test
echo "<div class='card info'>
    <h3>6. Actions de Test</h3>
    <p>Testez ces actions pour diagnostiquer le problème :</p>
    
    <div style='margin: 20px 0;'>
        <a href='index.php' class='btn'>🔍 Tester l'index.php</a>
        <a href='login.php' class='btn'>🔐 Tester la connexion</a>
        <a href='register.php' class='btn'>📝 Tester l'inscription</a>
        <a href='install_check.php' class='btn'>⚙️ Vérification complète</a>
    </div>
    
    <div class='code'>
        <strong>Test rapide en ligne de commande :</strong><br>
        php -l index.php<br>
        php -l assets/css/style.css
    </div>
</div>";

// 7. Informations système
echo "<div class='card info'>
    <h3>7. Informations Système</h3>
    <table>
        <tr><th>Élément</th><th>Valeur</th></tr>
        <tr><td>Système d'exploitation</td><td>" . PHP_OS . "</td></tr>
        <tr><td>Architecture</td><td>" . PHP_OS_FAMILY . "</td></tr>
        <tr><td>Version PHP</td><td>" . PHP_VERSION . "</td></tr>
        <tr><td>Extensions chargées</td><td>" . implode(', ', get_loaded_extensions()) . "</td></tr>
        <tr><td>Dossier de travail</td><td>" . getcwd() . "</td></tr>
        <tr><td>Fichier actuel</td><td>" . __FILE__ . "</td></tr>
    </table>
</div>";

echo "<div class='card warning'>
    <h3>⚠️ Important</h3>
    <p><strong>Supprimez ce fichier (debug_accueil.php) après avoir résolu vos problèmes !</strong></p>
    <p>Ce fichier expose des informations sensibles sur votre serveur et ne doit pas rester en production.</p>
</div>";

echo "</div></body></html>";
?>