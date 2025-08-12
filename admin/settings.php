<?php
require_once '../config/functions.php';
checkAdmin();

// Traitement de la mise à jour des paramètres
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    $site_name = sanitizeInput($_POST['site_name']);
    $contact_email = sanitizeInput($_POST['contact_email']);
    $support_phone = sanitizeInput($_POST['support_phone']);
    $maintenance_mode = isset($_POST['maintenance_mode']) ? 1 : 0;
    $max_upload_size = (int)$_POST['max_upload_size'];
    $session_timeout = (int)$_POST['session_timeout'];
    
    try {
        // Mise à jour des paramètres
        $stmt = $pdo->prepare("
            INSERT INTO settings (setting_key, setting_value) 
            VALUES (?, ?) 
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");
        
        $settings = [
            'site_name' => $site_name,
            'contact_email' => $contact_email,
            'support_phone' => $support_phone,
            'maintenance_mode' => $maintenance_mode,
            'max_upload_size' => $max_upload_size,
            'session_timeout' => $session_timeout
        ];
        
        foreach ($settings as $key => $value) {
            $stmt->execute([$key, $value]);
        }
        
        $success_message = "Paramètres mis à jour avec succès !";
        
        // Mise à jour des variables de session si nécessaire
        $_SESSION['site_settings'] = $settings;
        
    } catch (PDOException $e) {
        $error_message = "Erreur lors de la mise à jour des paramètres : " . $e->getMessage();
    }
}

// Récupération des paramètres actuels
try {
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    $settings_data = $stmt->fetchAll();
    
    $current_settings = [];
    foreach ($settings_data as $setting) {
        $current_settings[$setting['setting_key']] = $setting['setting_value'];
    }
    
    // Valeurs par défaut
    $site_name = $current_settings['site_name'] ?? 'RemboursePRO';
    $contact_email = $current_settings['contact_email'] ?? 'contact@remboursepro.com';
    $support_phone = $current_settings['support_phone'] ?? '+33 1 23 45 67 89';
    $maintenance_mode = $current_settings['maintenance_mode'] ?? 0;
    $max_upload_size = $current_settings['max_upload_size'] ?? 5;
    $session_timeout = $current_settings['session_timeout'] ?? 3600;
    
} catch (PDOException $e) {
    $error_message = "Erreur lors de la récupération des paramètres.";
    // Valeurs par défaut en cas d'erreur
    $site_name = 'RemboursePRO';
    $contact_email = 'contact@remboursepro.com';
    $support_phone = '+33 1 23 45 67 89';
    $maintenance_mode = 0;
    $max_upload_size = 5;
    $session_timeout = 3600;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paramètres du Site - RemboursePRO Admin</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <div class="sidebar bg-dark text-white">
            <div class="sidebar-header p-3">
                <h5 class="mb-0">
                    <i class="bi bi-gear me-2"></i>Administration
                </h5>
            </div>
            <nav class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="dashboard.php">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="remboursements.php">
                            <i class="bi bi-credit-card me-2"></i>Remboursements
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="utilisateurs.php">
                            <i class="bi bi-people me-2"></i>Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white active" href="settings.php">
                            <i class="bi bi-gear me-2"></i>Paramètres
                        </a>
                    </li>
                    <li class="nav-item mt-3">
                        <a class="nav-link text-white-50" href="../index.php">
                            <i class="bi bi-house me-2"></i>Retour au site
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="../logout.php">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content flex-grow-1">
            <!-- Header -->
            <header class="bg-white shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">
                        <i class="bi bi-gear me-2"></i>Paramètres du Site
                    </h1>
                    <div class="d-flex align-items-center">
                        <span class="text-muted me-3">Connecté en tant qu'administrateur</span>
                        <a href="../logout.php" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
                        </a>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="p-4">
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i><?php echo $success_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i><?php echo $error_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Settings Form -->
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">
                                    <i class="bi bi-sliders me-2"></i>Configuration Générale
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST">
                                    <div class="row g-3">
                                        <!-- Informations du site -->
                                        <div class="col-12">
                                            <h6 class="text-primary mb-3">
                                                <i class="bi bi-info-circle me-2"></i>Informations du Site
                                            </h6>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="site_name" class="form-label">Nom du Site *</label>
                                            <input type="text" class="form-control" id="site_name" name="site_name" 
                                                   value="<?php echo htmlspecialchars($site_name); ?>" required>
                                            <div class="form-text">Nom affiché dans le titre et l'en-tête</div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="contact_email" class="form-label">Email de Contact *</label>
                                            <input type="email" class="form-control" id="contact_email" name="contact_email" 
                                                   value="<?php echo htmlspecialchars($contact_email); ?>" required>
                                            <div class="form-text">Email principal pour les communications</div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="support_phone" class="form-label">Téléphone Support</label>
                                            <input type="tel" class="form-control" id="support_phone" name="support_phone" 
                                                   value="<?php echo htmlspecialchars($support_phone); ?>">
                                            <div class="form-text">Numéro de téléphone du support client</div>
                                        </div>
                                        
                                        <!-- Paramètres système -->
                                        <div class="col-12 mt-4">
                                            <h6 class="text-primary mb-3">
                                                <i class="bi bi-cpu me-2"></i>Paramètres Système
                                            </h6>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="max_upload_size" class="form-label">Taille Max Upload (MB)</label>
                                            <select class="form-select" id="max_upload_size" name="max_upload_size">
                                                <option value="1" <?php echo $max_upload_size == 1 ? 'selected' : ''; ?>>1 MB</option>
                                                <option value="2" <?php echo $max_upload_size == 2 ? 'selected' : ''; ?>>2 MB</option>
                                                <option value="5" <?php echo $max_upload_size == 5 ? 'selected' : ''; ?>>5 MB</option>
                                                <option value="10" <?php echo $max_upload_size == 10 ? 'selected' : ''; ?>>10 MB</option>
                                                <option value="20" <?php echo $max_upload_size == 20 ? 'selected' : ''; ?>>20 MB</option>
                                            </select>
                                            <div class="form-text">Taille maximale des fichiers uploadés</div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="session_timeout" class="form-label">Timeout Session (secondes)</label>
                                            <select class="form-select" id="session_timeout" name="session_timeout">
                                                <option value="1800" <?php echo $session_timeout == 1800 ? 'selected' : ''; ?>>30 minutes</option>
                                                <option value="3600" <?php echo $session_timeout == 3600 ? 'selected' : ''; ?>>1 heure</option>
                                                <option value="7200" <?php echo $session_timeout == 7200 ? 'selected' : ''; ?>>2 heures</option>
                                                <option value="14400" <?php echo $session_timeout == 14400 ? 'selected' : ''; ?>>4 heures</option>
                                                <option value="28800" <?php echo $session_timeout == 28800 ? 'selected' : ''; ?>>8 heures</option>
                                            </select>
                                            <div class="form-text">Durée de vie des sessions utilisateur</div>
                                        </div>
                                        
                                        <!-- Mode maintenance -->
                                        <div class="col-12">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" id="maintenance_mode" name="maintenance_mode" 
                                                       <?php echo $maintenance_mode ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="maintenance_mode">
                                                    <strong>Mode Maintenance</strong>
                                                </label>
                                                <div class="form-text">Activer pour restreindre l'accès aux utilisateurs non-admin</div>
                                            </div>
                                        </div>
                                        
                                        <!-- Boutons d'action -->
                                        <div class="col-12 mt-4">
                                            <div class="d-flex gap-2">
                                                <button type="submit" name="update_settings" class="btn btn-primary">
                                                    <i class="bi bi-check-circle me-2"></i>Enregistrer les Modifications
                                                </button>
                                                <button type="reset" class="btn btn-outline-secondary">
                                                    <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Sidebar des informations -->
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bi bi-info-circle me-2"></i>Informations
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="alert alert-info">
                                    <h6 class="alert-heading">
                                        <i class="bi bi-lightbulb me-2"></i>Conseils
                                    </h6>
                                    <ul class="mb-0 small">
                                        <li>Modifiez ces paramètres avec précaution</li>
                                        <li>Testez les changements en environnement de développement</li>
                                        <li>Le mode maintenance bloque l'accès aux clients</li>
                                        <li>Les sessions sont automatiquement nettoyées</li>
                                    </ul>
                                </div>
                                
                                <div class="alert alert-warning">
                                    <h6 class="alert-heading">
                                        <i class="bi bi-exclamation-triangle me-2"></i>Attention
                                    </h6>
                                    <p class="mb-0 small">
                                        Certains paramètres nécessitent un redémarrage du serveur pour prendre effet.
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Statistiques rapides -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h6 class="mb-0">
                                    <i class="bi bi-graph-up me-2"></i>Statistiques
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <div class="border-end">
                                            <h4 class="text-primary mb-1"><?php echo $max_upload_size; ?> MB</h4>
                                            <small class="text-muted">Upload Max</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <h4 class="text-success mb-1"><?php echo gmdate('H:i:s', $session_timeout); ?></h4>
                                        <small class="text-muted">Session</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>