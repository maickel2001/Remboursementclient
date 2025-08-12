<?php
require_once '../config/functions.php';
require_once '../config/database.php';
checkClient();

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant_rembourser = trim($_POST['montant_rembourser'] ?? '');
    $remboursement_effectue = trim($_POST['remboursement_effectue'] ?? '');
    $moyen_paiement = trim($_POST['moyen_paiement'] ?? '');
    $type_carte = trim($_POST['type_carte'] ?? '');
    $numeros_cartes = trim($_POST['numeros_cartes'] ?? '');
    $code_rechargement = trim($_POST['numero_carte'] ?? '');
    
    // Validation
    if (empty($montant_rembourser) || empty($remboursement_effectue) || empty($moyen_paiement)) {
        $error_message = 'Veuillez remplir tous les champs obligatoires.';
    } elseif ($moyen_paiement === 'carte_recharge' && empty($type_carte)) {
        $error_message = 'Veuillez sélectionner le type de carte de recharge.';
    } elseif ($moyen_paiement === 'carte_recharge' && empty($numeros_cartes)) {
        $error_message = 'Veuillez saisir les numéros de cartes de recharge.';
    } elseif ($moyen_paiement === 'code_rechargement' && empty($code_rechargement)) {
        $error_message = 'Veuillez saisir le code de rechargement.';
    } else {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO remboursements (user_id, montant_rembourser, remboursement_effectue, 
                reste_rembourser, moyen_paiement, type_carte, numeros_cartes, code_rechargement, 
                statut, date_creation) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'en_attente', NOW())
            ");
            
            $reste_rembourser = $montant_rembourser - $remboursement_effectue;
            
            $stmt->execute([
                $_SESSION['user_id'],
                $montant_rembourser,
                $remboursement_effectue,
                $reste_rembourser,
                $moyen_paiement,
                $type_carte,
                $numeros_cartes,
                $code_rechargement
            ]);
            
            $success_message = 'Votre demande de remboursement a été soumise avec succès !';
            
            // Réinitialiser le formulaire
            $_POST = array();
            
        } catch (PDOException $e) {
            $error_message = 'Erreur lors de la soumission. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouveau Remboursement - RemboursePRO</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --glass-bg: rgba(255, 255, 255, 0.08);
            --glass-border: rgba(255, 255, 255, 0.15);
            --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            --text-primary: #ffffff;
            --text-secondary: rgba(255, 255, 255, 0.9);
            --text-muted: rgba(255, 255, 255, 0.7);
            --accent-primary: #00d4ff;
            --accent-secondary: #ff6b9d;
            --accent-tertiary: #a855f7;
            --gradient-primary: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-secondary: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --gradient-accent: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --gradient-success: linear-gradient(135deg, #10b981 0%, #059669 100%);
            --gradient-warning: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            --gradient-info: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            line-height: 1.6;
            background: linear-gradient(135deg, #0f0f23 0%, #1a1a2e 50%, #16213e 100%);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(255, 107, 157, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(0, 212, 255, 0.1) 0%, transparent 50%);
            z-index: -1;
            animation: float 20s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(1deg); }
            66% { transform: translateY(10px) rotate(-1deg); }
        }

        /* Sidebar Glassmorphism */
        .sidebar {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 280px;
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-header {
            background: var(--gradient-accent);
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .sidebar-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        .sidebar-header:hover::before {
            left: 100%;
        }

        .sidebar-brand {
            font-size: 1.8rem;
            font-weight: 900;
            color: var(--text-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .sidebar-brand i {
            font-size: 2rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.5rem;
            border-radius: 12px;
            backdrop-filter: blur(10px);
        }

        .sidebar-nav {
            padding: 2rem 0;
        }

        .sidebar-nav .nav-link {
            color: var(--text-secondary);
            padding: 1rem 2rem;
            margin: 0.5rem 1rem;
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 500;
        }

        .sidebar-nav .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient-accent);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .sidebar-nav .nav-link:hover::before,
        .sidebar-nav .nav-link.active::before {
            left: 0;
        }

        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            color: var(--text-primary);
            transform: translateX(10px);
        }

        .sidebar-nav .nav-link i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            padding: 2rem;
            min-height: 100vh;
        }

        /* Header Section */
        .page-header {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: left 0.8s ease;
        }

        .page-header:hover::before {
            left: 100%;
        }

        .page-title {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 800;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 0;
        }

        /* Form Container */
        .form-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .form-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .form-container:hover::before {
            left: 100%;
        }

        /* Form Elements */
        .form-label {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        .form-control, .form-select {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            color: var(--text-primary);
            padding: 1rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .form-control:focus, .form-select:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 212, 255, 0.25);
            color: var(--text-primary);
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Conditional Fields */
        .conditional-field {
            display: none;
            animation: slideDown 0.3s ease-out;
        }

        .conditional-field.show {
            display: block;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card Fields */
        .card-field {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .card-field:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(0, 212, 255, 0.2);
        }

        .card-field label {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 0.75rem;
        }

        /* Action Buttons */
        .btn-primary {
            background: var(--gradient-accent);
            border: none;
            border-radius: 50px;
            padding: 1rem 2.5rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--text-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: var(--gradient-secondary);
            transition: left 0.3s ease;
            z-index: -1;
        }

        .btn-primary:hover::before {
            left: 0;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.3);
        }

        .btn-outline-primary {
            background: transparent;
            border: 2px solid var(--accent-primary);
            color: var(--accent-primary);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-primary:hover {
            background: var(--gradient-accent);
            border-color: transparent;
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        .btn-outline-danger {
            background: transparent;
            border: 2px solid var(--accent-secondary);
            color: var(--accent-secondary);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-danger:hover {
            background: var(--gradient-secondary);
            border-color: transparent;
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        /* Alert Messages */
        .alert {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .alert-success {
            border-left: 4px solid #10b981;
            background: rgba(16, 185, 129, 0.1);
        }

        .alert-danger {
            border-left: 4px solid #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }

        .alert-warning {
            border-left: 4px solid #f59e0b;
            background: rgba(245, 158, 11, 0.1);
        }

        /* Mobile Toggle */
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1001;
            background: var(--gradient-accent);
            border: none;
            border-radius: 12px;
            padding: 0.75rem;
            color: var(--text-primary);
            font-size: 1.2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 100%;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 1rem;
            }
            
            .mobile-toggle {
                display: block;
            }
            
            .page-header, .form-container {
                padding: 2rem 1.5rem;
            }
            
            .page-title {
                font-size: 2.5rem;
            }
        }

        /* Animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fade-in-up.animate {
            opacity: 1;
            transform: translateY(0);
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-accent);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--gradient-secondary);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="#" class="sidebar-brand">
                <i class="bi bi-currency-exchange"></i>
                RemboursePRO
            </a>
        </div>
        
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-link">
                <i class="bi bi-house-door"></i>Dashboard
            </a>
            <a href="remboursement.php" class="nav-link active">
                <i class="bi bi-plus-circle"></i>Nouveau Remboursement
            </a>
            <a href="historique.php" class="nav-link">
                <i class="bi bi-clock-history"></i>Historique
            </a>
            <a href="calculateur.php" class="nav-link">
                <i class="bi bi-calculator"></i>Calculateur
            </a>
            <a href="profil.php" class="nav-link">
                <i class="bi bi-person"></i>Profil
            </a>
            <hr style="border-color: rgba(255, 255, 255, 0.1); margin: 2rem 1rem;">
            <a href="../logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right"></i>Déconnexion
            </a>
        </nav>
    </div>
    
    <!-- Bouton mobile -->
    <button class="mobile-toggle" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>
    
    <!-- Contenu principal -->
    <div class="main-content">
        <!-- Header Section -->
        <div class="page-header fade-in-up">
            <h1 class="page-title">Nouveau Remboursement 💳</h1>
            <p class="page-subtitle">Soumettez votre demande de remboursement en quelques étapes simples</p>
        </div>
        
        <!-- Messages d'alerte -->
        <?php if ($success_message): ?>
            <div class="alert alert-success fade-in-up" role="alert">
                <i class="bi bi-check-circle me-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="alert alert-danger fade-in-up" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <!-- Formulaire -->
        <div class="form-container fade-in-up" data-delay="100">
            <form method="POST" action="" id="remboursementForm">
                <!-- Montants -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label for="montant_rembourser" class="form-label">
                            <i class="bi bi-currency-euro me-2"></i>Montant à Rembourser *
                        </label>
                        <input type="number" 
                               class="form-control form-control-lg" 
                               id="montant_rembourser" 
                               name="montant_rembourser" 
                               step="0.01" 
                               min="0" 
                               required
                               value="<?php echo htmlspecialchars($_POST['montant_rembourser'] ?? ''); ?>"
                               oninput="calculerRemboursement()">
                    </div>
                    
                    <div class="col-md-6">
                        <label for="remboursement_effectue" class="form-label">
                            <i class="bi bi-check-circle me-2"></i>Remboursement Effectué *
                        </label>
                        <input type="number" 
                               class="form-control form-control-lg" 
                               id="remboursement_effectue" 
                               name="remboursement_effectue" 
                               step="0.01" 
                               min="0" 
                               required
                               value="<?php echo htmlspecialchars($_POST['remboursement_effectue'] ?? ''); ?>"
                               oninput="calculerRemboursement()">
                    </div>
                </div>
                
                <!-- Calcul automatique -->
                <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card-field text-center">
                            <label class="form-label text-muted">Total à Rembourser</label>
                            <div class="h4 mb-0 text-primary" id="totalARembourser">0,00 €</div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card-field text-center">
                            <label class="form-label text-muted">Remboursement Effectué</label>
                            <div class="h4 mb-0 text-success" id="rembEffectue">0,00 €</div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card-field text-center">
                            <label class="form-label text-muted">Reste à Rembourser</label>
                            <div class="h4 mb-0 text-warning" id="resteARembourser">0,00 €</div>
                        </div>
                    </div>
                </div>
                
                <!-- Moyen de paiement -->
                <div class="mb-4">
                    <label for="moyen_paiement" class="form-label">
                        <i class="bi bi-credit-card me-2"></i>Moyen de Paiement *
                    </label>
                    <select class="form-select form-select-lg" id="moyen_paiement" name="moyen_paiement" required>
                        <option value="">Choisissez votre moyen de paiement</option>
                        <option value="carte_recharge" <?php echo ($_POST['moyen_paiement'] ?? '') === 'carte_recharge' ? 'selected' : ''; ?>>Carte de Recharge</option>
                        <option value="code_rechargement" <?php echo ($_POST['moyen_paiement'] ?? '') === 'code_rechargement' ? 'selected' : ''; ?>>Code de Rechargement</option>
                        <option value="carte_bancaire" <?php echo ($_POST['moyen_paiement'] ?? '') === 'carte_bancaire' ? 'selected' : ''; ?>>Carte Bancaire</option>
                    </select>
                </div>
                
                <!-- Champs conditionnels pour Carte de Recharge -->
                <div id="carte_recharge_fields" class="conditional-field">
                    <div class="mb-4">
                        <label for="type_carte" class="form-label">
                            <i class="bi bi-card-text me-2"></i>Type de Carte de Recharge *
                        </label>
                        <select class="form-select form-select-lg" id="type_carte" name="type_carte" onchange="showCardFields()">
                            <option value="">Choisissez le type de carte</option>
                            <option value="transcash" <?php echo ($_POST['type_carte'] ?? '') === 'transcash' ? 'selected' : ''; ?>>Transcash</option>
                            <option value="neosurf" <?php echo ($_POST['type_carte'] ?? '') === 'neosurf' ? 'selected' : ''; ?>>Neosurf</option>
                            <option value="pcs" <?php echo ($_POST['type_carte'] ?? '') === 'pcs' ? 'selected' : ''; ?>>PCS</option>
                        </select>
                    </div>
                    
                    <!-- Champs de cartes (initialement cachés) -->
                    <div id="card_fields_container" style="display: none;">
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="bi bi-123 me-2"></i>Numéros de Cartes de Recharge
                            </label>
                            <p class="text-muted small">Saisissez vos codes de 12 chiffres. Vous pouvez ajouter ou supprimer des cartes selon vos besoins.</p>
                            
                            <div id="cards_container">
                                <!-- Les champs de cartes seront générés ici -->
                            </div>
                            
                            <div class="mt-3">
                                <button type="button" class="btn btn-outline-primary btn-sm" id="addCardBtn" onclick="addCardField()">
                                    <i class="bi bi-plus-circle me-2"></i>Ajouter une Carte
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-sm ms-2" id="removeCardBtn" onclick="removeLastCard()" style="display: none;">
                                    <i class="bi bi-trash me-2"></i>Supprimer la Dernière Carte
                                </button>
                            </div>
                            
                            <input type="hidden" id="numeros_cartes_complets" name="numeros_cartes">
                        </div>
                    </div>
                </div>
                
                <!-- Champs conditionnels pour Code de Rechargement -->
                <div id="code_rechargement_fields" class="conditional-field">
                    <div class="mb-4">
                        <label for="code_rechargement" class="form-label">
                            <i class="bi bi-key me-2"></i>Code de Rechargement (12 chiffres) *
                        </label>
                        <input type="text" 
                               class="form-control form-control-lg" 
                               id="code_rechargement" 
                               name="numero_carte" 
                               placeholder="123456789012" 
                               maxlength="12" 
                               pattern="[0-9]{12}" 
                               title="Veuillez entrer exactement 12 chiffres"
                               value="<?php echo htmlspecialchars($_POST['numero_carte'] ?? ''); ?>">
                    </div>
                </div>
                
                <!-- Message pour Carte Bancaire -->
                <div id="carte_bancaire_message" class="conditional-field">
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Maintenance :</strong> Le paiement par carte bancaire est temporairement indisponible. 
                        Veuillez choisir un autre moyen de paiement.
                    </div>
                </div>
                
                <!-- Bouton de soumission -->
                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-send me-2"></i>Soumettre la Demande
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        
        // Gestion des champs conditionnels
        document.getElementById('moyen_paiement').addEventListener('change', function() {
            const moyenPaiement = this.value;
            
            // Masquer tous les champs conditionnels
            document.querySelectorAll('.conditional-field').forEach(field => {
                field.classList.remove('show');
            });
            
            // Afficher les champs appropriés
            if (moyenPaiement === 'carte_recharge') {
                document.getElementById('carte_recharge_fields').classList.add('show');
            } else if (moyenPaiement === 'code_rechargement') {
                document.getElementById('code_rechargement_fields').classList.add('show');
            } else if (moyenPaiement === 'carte_bancaire') {
                document.getElementById('carte_bancaire_message').classList.add('show');
            }
        });
        
        // Calcul automatique des montants
        document.getElementById('montant_rembourser').addEventListener('input', calculerRemboursement);
        document.getElementById('remboursement_effectue').addEventListener('input', calculerRemboursement);
        
        function calculerRemboursement() {
            const montantTotal = parseFloat(document.getElementById('montant_rembourser').value) || 0;
            const remboursementEffectue = parseFloat(document.getElementById('remboursement_effectue').value) || 0;
            const resteARembourser = Math.max(0, montantTotal - remboursementEffectue);
            
            document.getElementById('totalARembourser').textContent = formatMoney(montantTotal);
            document.getElementById('rembEffectue').textContent = formatMoney(remboursementEffectue);
            document.getElementById('resteARembourser').textContent = formatMoney(resteARembourser);
        }
        
        function formatMoney(amount) {
            return new Intl.NumberFormat('fr-FR', {
                style: 'currency',
                currency: 'EUR'
            }).format(amount);
        }
        
        // Variables globales pour la gestion des cartes
        let cardCount = 0;
        const maxCards = 20; // Limite maximale de 20 cartes
        
        // Afficher les champs de cartes quand le type est sélectionné
        function showCardFields() {
            const typeCarte = document.getElementById('type_carte').value;
            const cardFieldsContainer = document.getElementById('card_fields_container');
            
            if (typeCarte) {
                cardFieldsContainer.style.display = 'block';
                if (cardCount === 0) {
                    // Créer 5 champs de cartes au début
                    for (let i = 0; i < 5; i++) {
                        addCardField();
                    }
                }
            } else {
                cardFieldsContainer.style.display = 'none';
                cardCount = 0;
                document.getElementById('cards_container').innerHTML = '';
                updateAddRemoveButtons();
            }
        }
        
        // Créer un champ de carte simple
        function addCardField() {
            if (cardCount >= maxCards) {
                alert(`Vous ne pouvez pas ajouter plus de ${maxCards} cartes.`);
                return;
            }
            
            cardCount++;
            const cardId = `card_${cardCount}`;
            
            const cardHtml = `
                <div class="card-field mb-3" id="${cardId}">
                    <div class="mb-2">
                        <label class="form-label fw-bold mb-0">Carte ${cardCount}</label>
                    </div>
                    <input type="text" 
                           class="form-control form-control-lg" 
                           id="input_${cardId}" 
                           placeholder="123456789012" 
                           maxlength="12" 
                           oninput="validateCardInput(this, '${cardId}')"
                           onkeypress="return onlyNumbers(event)">
                    <div class="mt-2">
                        <small class="text-muted">Code de 12 chiffres</small>
                    </div>
                </div>
            `;
            
            document.getElementById('cards_container').insertAdjacentHTML('beforeend', cardHtml);
            updateAddRemoveButtons();
        }
        
        // Validation d'un champ de carte
        function validateCardInput(input, cardId) {
            // Supprimer tous les caractères non numériques
            input.value = input.value.replace(/\D/g, '');
            
            // Limiter à 12 chiffres
            if (input.value.length > 12) {
                input.value = input.value.substring(0, 12);
            }
            
            // Mettre à jour le champ caché
            updateHiddenField();
        }
        
        // Supprimer la dernière carte
        function removeLastCard() {
            if (cardCount > 1) {
                const lastCard = document.getElementById(`card_${cardCount}`);
                if (lastCard) {
                    lastCard.remove();
                    cardCount--;
                    updateAddRemoveButtons();
                    updateHiddenField();
                }
            }
        }
        
        // Mettre à jour l'affichage des boutons d'ajout/suppression
        function updateAddRemoveButtons() {
            const addBtn = document.getElementById('addCardBtn');
            const removeBtn = document.getElementById('removeCardBtn');
            
            if (addBtn) {
                addBtn.style.display = (cardCount < maxCards) ? 'inline-block' : 'none';
            }
            
            if (removeBtn) {
                removeBtn.style.display = (cardCount > 1) ? 'inline-block' : 'none';
            }
        }
        
        function onlyNumbers(event) {
            const charCode = event.which ? event.which : event.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }
        
        // Mettre à jour le champ caché avec tous les numéros de cartes
        function updateHiddenField() {
            const numerosCartes = [];
            
            for (let i = 1; i <= cardCount; i++) {
                const input = document.getElementById(`input_card_${i}`);
                if (input && input.value.trim() !== '') {
                    numerosCartes.push(input.value.trim());
                }
            }
            
            document.getElementById('numeros_cartes_complets').value = numerosCartes.join(',');
        }
        
        // Validation du formulaire
        document.getElementById('remboursementForm').addEventListener('submit', function(e) {
            const moyenPaiement = document.getElementById('moyen_paiement').value;
            
            if (moyenPaiement === 'carte_recharge') {
                const typeCarte = document.getElementById('type_carte').value;
                const numerosCartes = document.getElementById('numeros_cartes_complets').value;
                
                if (!typeCarte) {
                    e.preventDefault();
                    alert('Veuillez sélectionner le type de carte de recharge.');
                    return false;
                }
                
                if (!numerosCartes || numerosCartes.trim() === '') {
                    e.preventDefault();
                    alert('Veuillez saisir au moins un numéro de carte de recharge.');
                    return false;
                }
                
                // Vérifier que chaque carte remplie a exactement 12 chiffres
                const numerosArray = numerosCartes.split(',').filter(num => num.trim() !== '');
                
                if (numerosArray.length === 0) {
                    e.preventDefault();
                    alert('Veuillez saisir au moins un numéro de carte de recharge.');
                    return false;
                }
                
                for (let numero of numerosArray) {
                    if (numero.length !== 12 || !/^\d{12}$/.test(numero)) {
                        e.preventDefault();
                        alert('Chaque numéro de carte doit contenir exactement 12 chiffres.');
                        return false;
                    }
                }
            } else if (moyenPaiement === 'code_rechargement') {
                const codeRechargement = document.getElementById('code_rechargement').value;
                
                if (!codeRechargement || codeRechargement.length !== 12 || !/^\d{12}$/.test(codeRechargement)) {
                    e.preventDefault();
                    alert('Le code de rechargement doit contenir exactement 12 chiffres.');
                    return false;
                }
            }
        });
        
        // Animation au scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const delay = entry.target.dataset.delay || 0;
                    setTimeout(() => {
                        entry.target.classList.add('animate');
                    }, delay);
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.fade-in-up').forEach(el => {
            observer.observe(el);
        });
        
        // Fermer sidebar sur mobile en cliquant à l'extérieur
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const mobileToggle = document.querySelector('.mobile-toggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !mobileToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    </script>
</body>
</html>