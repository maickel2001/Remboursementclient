<?php
// Fichier de vérification de l'installation RemboursePRO
// À supprimer après la mise en production

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Vérification Installation - RemboursePRO</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
</head>
<body class='bg-light'>
    <div class='container py-5'>
        <div class='row justify-content-center'>
            <div class='col-lg-8'>
                <div class='card shadow'>
                    <div class='card-header bg-primary text-white'>
                        <h3 class='mb-0'>
                            <i class='bi bi-gear me-2'></i>Vérification de l'Installation RemboursePRO
                        </h3>
                    </div>
                    <div class='card-body'>";

// Vérification PHP
echo "<h5 class='text-primary mb-3'>1. Vérification PHP</h5>";
echo "<div class='table-responsive'>";
echo "<table class='table table-sm'>";
echo "<tr><td>Version PHP</td><td>" . phpversion() . "</td><td>" . (version_compare(PHP_VERSION, '7.4.0') >= 0 ? "✅ OK" : "❌ Version trop ancienne") . "</td></tr>";
echo "<tr><td>Extension PDO</td><td>" . (extension_loaded('pdo') ? "Chargée" : "Non chargée") . "</td><td>" . (extension_loaded('pdo') ? "✅ OK" : "❌ Manquante") . "</td></tr>";
echo "<tr><td>Extension PDO MySQL</td><td>" . (extension_loaded('pdo_mysql') ? "Chargée" : "Non chargée") . "</td><td>" . (extension_loaded('pdo_mysql') ? "✅ OK" : "❌ Manquante") . "</td></tr>";
echo "<tr><td>Extension OpenSSL</td><td>" . (extension_loaded('openssl') ? "Chargée" : "Non chargée") . "</td><td>" . (extension_loaded('openssl') ? "✅ OK" : "❌ Manquante") . "</td></tr>";
echo "<tr><td>Extension GD</td><td>" . (extension_loaded('gd') ? "Chargée" : "Non chargée") . "</td><td>" . (extension_loaded('gd') ? "✅ OK" : "❌ Manquante") . "</td></tr>";
echo "</table></div>";

// Vérification des fichiers
echo "<h5 class='text-primary mb-3 mt-4'>2. Vérification des Fichiers</h5>";
$required_files = [
    'index.php',
    'config/functions.php',
    'config/database.php',
    'assets/css/style.css',
    'assets/js/main.js',
    'client/dashboard.php',
    'admin/dashboard.php',
    'database/schema.sql'
];

echo "<div class='table-responsive'>";
echo "<table class='table table-sm'>";
foreach ($required_files as $file) {
    $exists = file_exists($file);
    $readable = is_readable($file);
    echo "<tr>";
    echo "<td>$file</td>";
    echo "<td>" . ($exists ? "Existe" : "Manquant") . "</td>";
    echo "<td>" . ($readable ? "Lisible" : "Non lisible") . "</td>";
    echo "<td>" . ($exists && $readable ? "✅ OK" : "❌ Problème") . "</td>";
    echo "</tr>";
}
echo "</table></div>";

// Vérification des permissions
echo "<h5 class='text-primary mb-3 mt-4'>3. Vérification des Permissions</h5>";
$directories = [
    'assets/images/profiles',
    'config',
    'client',
    'admin'
];

echo "<div class='table-responsive'>";
echo "<table class='table table-sm'>";
foreach ($directories as $dir) {
    $exists = is_dir($dir);
    $writable = is_writable($dir);
    echo "<tr>";
    echo "<td>$dir/</td>";
    echo "<td>" . ($exists ? "Existe" : "Manquant") . "</td>";
    echo "<td>" . ($writable ? "Écriture OK" : "Pas d'écriture") . "</td>";
    echo "<td>" . ($exists && $writable ? "✅ OK" : "❌ Problème") . "</td>";
    echo "</tr>";
}
echo "</table></div>";

// Vérification de la base de données
echo "<h5 class='text-primary mb-3 mt-4'>4. Vérification de la Base de Données</h5>";
try {
    require_once 'config/database.php';
    
    if (isDatabaseConnected()) {
        echo "<div class='alert alert-success'>";
        echo "<strong>✅ Connexion réussie !</strong><br>";
        echo "La base de données est accessible.";
        echo "</div>";
        
        // Test des tables
        try {
            $stmt = $pdo->query("SHOW TABLES");
            $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            echo "<div class='table-responsive'>";
            echo "<table class='table table-sm'>";
            echo "<tr><th>Table</th><th>Statut</th></tr>";
            
            $required_tables = ['users', 'remboursements', 'settings'];
            foreach ($required_tables as $table) {
                $exists = in_array($table, $tables);
                echo "<tr>";
                echo "<td>$table</td>";
                echo "<td>" . ($exists ? "✅ Existe" : "❌ Manquante") . "</td>";
                echo "</tr>";
            }
            echo "</table></div>";
            
        } catch (PDOException $e) {
            echo "<div class='alert alert-warning'>";
            echo "<strong>⚠️ Tables non vérifiées :</strong> " . $e->getMessage();
            echo "</div>";
        }
        
    } else {
        echo "<div class='alert alert-danger'>";
        echo "<strong>❌ Connexion échouée !</strong><br>";
        echo "Impossible de se connecter à la base de données.";
        echo "</div>";
    }
    
} catch (Exception $e) {
    echo "<div class='alert alert-danger'>";
    echo "<strong>❌ Erreur de configuration :</strong><br>";
    echo $e->getMessage();
    echo "</div>";
}

// Recommandations
echo "<h5 class='text-primary mb-3 mt-4'>5. Recommandations</h5>";
echo "<div class='alert alert-info'>";
echo "<strong>📋 Étapes suivantes :</strong><br>";
echo "<ol>";
echo "<li>Configurez vos identifiants de base de données dans <code>config/database.php</code></li>";
echo "<li>Importez le schéma SQL depuis <code>database/schema.sql</code></li>";
echo "<li>Vérifiez que le dossier <code>assets/images/profiles/</code> est accessible en écriture</li>";
echo "<li>Testez la connexion et l'inscription d'un premier utilisateur</li>";
echo "<li>Supprimez ce fichier <code>install_check.php</code> après vérification</li>";
echo "</ol>";
echo "</div>";

// Bouton de test
echo "<div class='text-center mt-4'>";
echo "<a href='index.php' class='btn btn-primary me-2'>Tester l'Accueil</a>";
echo "<a href='login.php' class='btn btn-outline-primary me-2'>Tester la Connexion</a>";
echo "<a href='register.php' class='btn btn-outline-success'>Tester l'Inscription</a>";
echo "</div>";

echo "</div></div></div></div>";

echo "<script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js'></script>";
echo "</body></html>";
?>