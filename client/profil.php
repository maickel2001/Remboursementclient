<?php
require_once '../config/functions.php';
require_once '../config/database.php';
checkClient();

$success_message = '';
$error_message = '';

// Récupération des informations du client
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    // Récupération des statistiques
    $stmt = $pdo->prepare("
        SELECT 
            COUNT(*) as total_remboursements,
            SUM(CASE WHEN statut = 'validé' THEN montant_rembourser ELSE 0 END) as total_rembourse,
            SUM(CASE WHEN statut = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
            SUM(CASE WHEN statut = 'refusé' THEN 1 ELSE 0 END) as refuses
        FROM remboursements 
        WHERE user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $stats = $stmt->fetch();
    
} catch (PDOException $e) {
    $error_message = 'Erreur lors du chargement des données.';
}

// Traitement de la mise à jour du profil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    
    // Validation
    if (empty($nom) || empty($email)) {
        $error_message = 'Le nom et l\'email sont obligatoires.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'L\'email n\'est pas valide.';
    } else {
        try {
            // Vérifier si l'email existe déjà pour un autre utilisateur
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $_SESSION['user_id']]);
            
            if ($stmt->fetch()) {
                $error_message = 'Cet email est déjà utilisé par un autre utilisateur.';
            } else {
                // Mise à jour du profil
                $stmt = $pdo->prepare("
                    UPDATE users 
                    SET nom = ?, email = ?, telephone = ?, adresse = ? 
                    WHERE id = ?
                ");
                $stmt->execute([$nom, $email, $telephone, $adresse, $_SESSION['user_id']]);
                
                // Mettre à jour la session
                $_SESSION['nom'] = $nom;
                $_SESSION['email'] = $email;
                
                $success_message = 'Votre profil a été mis à jour avec succès !';
                
                // Recharger les données utilisateur
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
            }
        } catch (PDOException $e) {
            $error_message = 'Erreur lors de la mise à jour du profil.';
        }
    }
}

// Traitement de l'upload de photo
if (isset($_POST['upload_photo']) && isset($_FILES['photo'])) {
    $file = $_FILES['photo'];
    
    // Validation du fichier
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    $max_size = 5 * 1024 * 1024; // 5MB
    
    if (!in_array($file['type'], $allowed_types)) {
        $error_message = 'Seuls les formats JPEG, PNG et GIF sont autorisés.';
    } elseif ($file['size'] > $max_size) {
        $error_message = 'La taille du fichier ne doit pas dépasser 5MB.';
    } elseif ($file['error'] !== UPLOAD_ERR_OK) {
        $error_message = 'Erreur lors de l\'upload du fichier.';
    } else {
        try {
            // Créer le dossier profiles s'il n'existe pas
            $upload_dir = '../assets/images/profiles/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            // Générer un nom de fichier unique
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = 'profile_' . $_SESSION['user_id'] . '_' . time() . '.' . $extension;
            $filepath = $upload_dir . $filename;
            
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                // Mettre à jour la base de données
                $stmt = $pdo->prepare("UPDATE users SET photo = ? WHERE id = ?");
                $stmt->execute([$filename, $_SESSION['user_id']]);
                
                $success_message = 'Votre photo de profil a été mise à jour avec succès !';
                
                // Recharger les données utilisateur
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$_SESSION['user_id']]);
                $user = $stmt->fetch();
            } else {
                $error_message = 'Erreur lors de la sauvegarde de la photo.';
            }
        } catch (PDOException $e) {
            $error_message = 'Erreur lors de la mise à jour de la photo.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - RemboursePRO</title>
    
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

        /* Profile Section */
        .profile-section {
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

        .profile-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .profile-section:hover::before {
            left: 100%;
        }

        /* Profile Header */
        .profile-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1.5rem;
            position: relative;
            overflow: hidden;
            border: 4px solid var(--gradient-accent);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.3);
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            cursor: pointer;
        }

        .profile-avatar:hover .profile-avatar-overlay {
            opacity: 1;
        }

        .profile-avatar-overlay i {
            font-size: 2rem;
            color: var(--text-primary);
        }

        .profile-name {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .profile-email {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        /* Form Elements */
        .form-label {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.75rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            color: var(--text-primary);
            padding: 1rem 1.25rem;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 212, 255, 0.25);
            color: var(--text-primary);
            outline: none;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        /* Photo Upload */
        .photo-upload {
            background: rgba(255, 255, 255, 0.03);
            border: 2px dashed rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .photo-upload:hover {
            border-color: var(--accent-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .photo-upload i {
            font-size: 3rem;
            color: var(--accent-primary);
            margin-bottom: 1rem;
        }

        .photo-upload p {
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .photo-upload small {
            color: var(--text-muted);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .stats-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: left 0.6s ease;
        }

        .stats-card:hover::before {
            left: 100%;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.15);
        }

        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            color: var(--text-primary);
            margin: 0 auto 1rem;
            transition: all 0.3s ease;
        }

        .stats-card.primary .stats-icon { background: var(--gradient-accent); }
        .stats-card.success .stats-icon { background: var(--gradient-success); }
        .stats-card.warning .stats-icon { background: var(--gradient-warning); }
        .stats-card.info .stats-icon { background: var(--gradient-info); }

        .stats-card:hover .stats-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .stats-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 0.9rem;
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
            
            .page-header, .profile-section {
                padding: 2rem 1.5rem;
            }
            
            .page-title {
                font-size: 2.5rem;
            }
            
            .profile-avatar {
                width: 120px;
                height: 120px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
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
            <a href="remboursement.php" class="nav-link">
                <i class="bi bi-plus-circle"></i>Nouveau Remboursement
            </a>
            <a href="historique.php" class="nav-link">
                <i class="bi bi-clock-history"></i>Historique
            </a>
            <a href="calculateur.php" class="nav-link">
                <i class="bi bi-calculator"></i>Calculateur
            </a>
            <a href="profil.php" class="nav-link active">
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
            <h1 class="page-title">Mon Profil 👤</h1>
            <p class="page-subtitle">Gérez vos informations personnelles et votre photo de profil</p>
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
        
        <!-- Section Profil -->
        <div class="profile-section fade-in-up" data-delay="100">
            <!-- En-tête du profil -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php if ($user['photo']): ?>
                        <img src="../assets/images/profiles/<?php echo htmlspecialchars($user['photo']); ?>" 
                             alt="Photo de profil" id="profileImage">
                    <?php else: ?>
                        <img src="../assets/images/profiles/default.jpg" 
                             alt="Photo de profil par défaut" id="profileImage">
                    <?php endif; ?>
                    
                    <div class="profile-avatar-overlay" onclick="document.getElementById('photoInput').click()">
                        <i class="bi bi-camera"></i>
                    </div>
                </div>
                
                <h2 class="profile-name"><?php echo htmlspecialchars($user['nom']); ?></h2>
                <p class="profile-email"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            
            <!-- Statistiques -->
            <div class="stats-grid">
                <div class="stats-card primary">
                    <div class="stats-icon">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                    <div class="stats-value"><?php echo $stats['total_remboursements'] ?? 0; ?></div>
                    <div class="stats-label">Total Remboursements</div>
                </div>
                
                <div class="stats-card success">
                    <div class="stats-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stats-value"><?php echo formatMoney($stats['total_rembourse'] ?? 0); ?></div>
                    <div class="stats-label">Total Remboursé</div>
                </div>
                
                <div class="stats-card warning">
                    <div class="stats-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div class="stats-value"><?php echo $stats['en_attente'] ?? 0; ?></div>
                    <div class="stats-label">En Attente</div>
                </div>
                
                <div class="stats-card info">
                    <div class="stats-icon">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <div class="stats-value">Client</div>
                    <div class="stats-label">Votre Statut</div>
                </div>
            </div>
            
            <!-- Formulaire de mise à jour -->
            <form method="POST" action="" class="row g-4">
                <div class="col-md-6">
                    <label for="nom" class="form-label">
                        <i class="bi bi-person me-2"></i>Nom Complet *
                    </label>
                    <input type="text" 
                           class="form-control form-control-lg" 
                           id="nom" 
                           name="nom" 
                           value="<?php echo htmlspecialchars($user['nom'] ?? ''); ?>" 
                           required>
                </div>
                
                <div class="col-md-6">
                    <label for="email" class="form-label">
                        <i class="bi bi-envelope me-2"></i>Adresse Email *
                    </label>
                    <input type="email" 
                           class="form-control form-control-lg" 
                           id="email" 
                           name="email" 
                           value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" 
                           required>
                </div>
                
                <div class="col-md-6">
                    <label for="telephone" class="form-label">
                        <i class="bi bi-telephone me-2"></i>Numéro de Téléphone
                    </label>
                    <input type="tel" 
                           class="form-control form-control-lg" 
                           id="telephone" 
                           name="telephone" 
                           value="<?php echo htmlspecialchars($user['telephone'] ?? ''); ?>">
                </div>
                
                <div class="col-md-6">
                    <label for="adresse" class="form-label">
                        <i class="bi bi-geo-alt me-2"></i>Adresse
                    </label>
                    <input type="text" 
                           class="form-control form-control-lg" 
                           id="adresse" 
                           name="adresse" 
                           value="<?php echo htmlspecialchars($user['adresse'] ?? ''); ?>">
                </div>
                
                <div class="col-12 text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-lg px-5">
                        <i class="bi bi-check-circle me-2"></i>Mettre à Jour le Profil
                    </button>
                </div>
            </form>
        </div>
        
        <!-- Section Upload Photo -->
        <div class="profile-section fade-in-up" data-delay="200">
            <h3 class="mb-4" style="color: var(--text-primary);">
                <i class="bi bi-camera me-2"></i>Photo de Profil
            </h3>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="photo-upload" onclick="document.getElementById('photoInput').click()">
                    <i class="bi bi-cloud-upload"></i>
                    <p>Cliquez pour sélectionner une nouvelle photo</p>
                    <small>Formats acceptés : JPEG, PNG, GIF (max 5MB)</small>
                </div>
                
                <input type="file" 
                       id="photoInput" 
                       name="photo" 
                       accept="image/*" 
                       style="display: none;" 
                       onchange="previewImage(this)">
                
                <div class="text-center mt-3">
                    <button type="submit" name="upload_photo" class="btn btn-outline-primary">
                        <i class="bi bi-upload me-2"></i>Uploader la Photo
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
        
        // Prévisualisation de l'image
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    const profileImage = document.getElementById('profileImage');
                    profileImage.src = e.target.result;
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        }
        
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