<?php
session_start();

// Simulation des données de session pour le test
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
    $_SESSION['nom'] = 'Client Test';
}

// Données de test
$totalRemboursements = 5;
$totalMontant = 1250.50;
$enAttente = 2;
$derniersRemboursements = [
    [
        'montant_rembourser' => 250.00,
        'date_creation' => '2024-01-15',
        'statut' => 'validé'
    ],
    [
        'montant_rembourser' => 150.00,
        'date_creation' => '2024-01-10',
        'statut' => 'en_attente'
    ]
];

// Fonction de formatage pour le test
function formatMoney($amount) {
    return number_format($amount, 2, ',', ' ') . ' €';
}

// Fonction de badge pour le test
function getStatusBadge($status) {
    $badgeClass = '';
    switch ($status) {
        case 'validé':
            $badgeClass = 'status-validé';
            break;
        case 'en_attente':
            $badgeClass = 'status-en_attente';
            break;
        case 'refusé':
            $badgeClass = 'status-refusé';
            break;
        default:
            $badgeClass = 'status-en_attente';
    }
    
    return '<span class="status-badge ' . $badgeClass . '">' . ucfirst($status) . '</span>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Client - RemboursePRO (Test)</title>
    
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
        .dashboard-header {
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

        .dashboard-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: left 0.8s ease;
        }

        .dashboard-header:hover::before {
            left: 100%;
        }

        .welcome-text h1 {
            font-size: clamp(2.5rem, 5vw, 3.5rem);
            font-weight: 800;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            font-size: 1.2rem;
            color: var(--text-secondary);
            margin-bottom: 2rem;
        }

        .action-button {
            background: var(--gradient-accent);
            border: none;
            border-radius: 50px;
            padding: 1rem 2rem;
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--text-primary);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .action-button::before {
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

        .action-button:hover::before {
            left: 0;
        }

        .action-button:hover {
            transform: translateY(-5px);
            box-shadow: 0 25px 50px rgba(0, 212, 255, 0.3);
            color: var(--text-primary);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stats-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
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
            transform: translateY(-8px);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.15);
        }

        .stats-card.primary { border-left: 4px solid var(--accent-primary); }
        .stats-card.success { border-left: 4px solid #10b981; }
        .stats-card.warning { border-left: 4px solid #f59e0b; }
        .stats-card.info { border-left: 4px solid #3b82f6; }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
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
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .stats-label {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 1rem;
        }

        /* Recent Transactions */
        .transactions-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .transactions-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .transactions-section:hover::before {
            left: 100%;
        }

        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .section-title i {
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .transaction-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .transaction-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(0, 212, 255, 0.2);
            transform: translateX(5px);
        }

        .transaction-info h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .transaction-info small {
            color: var(--text-muted);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-validé {
            background: var(--gradient-success);
            color: var(--text-primary);
        }

        .status-en_attente {
            background: var(--gradient-warning);
            color: var(--text-primary);
        }

        .status-refusé {
            background: var(--gradient-secondary);
            color: var(--text-primary);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .view-all-btn {
            background: transparent;
            border: 2px solid rgba(0, 212, 255, 0.3);
            color: var(--accent-primary);
            border-radius: 50px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .view-all-btn:hover {
            background: var(--gradient-accent);
            border-color: transparent;
            color: var(--text-primary);
            transform: translateY(-2px);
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
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .dashboard-header {
                padding: 2rem 1.5rem;
            }
            
            .welcome-text h1 {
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
            <a href="dashboard.php" class="nav-link active">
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
        <div class="dashboard-header fade-in-up">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="welcome-text">
                        <h1>Bonjour, <?php echo htmlspecialchars($_SESSION['nom']); ?> ! 👋</h1>
                        <p>Bienvenue sur votre tableau de bord personnel. Voici un aperçu de vos remboursements et de votre activité.</p>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="remboursement.php" class="action-button">
                        <i class="bi bi-plus-circle"></i>
                        Nouveau Remboursement
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stats-card primary fade-in-up" data-delay="100">
                <div class="stats-icon">
                    <i class="bi bi-currency-exchange"></i>
                </div>
                <div class="stats-value"><?php echo $totalRemboursements; ?></div>
                <div class="stats-label">Total Remboursements</div>
            </div>
            
            <div class="stats-card success fade-in-up" data-delay="200">
                <div class="stats-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stats-value"><?php echo formatMoney($totalMontant); ?></div>
                <div class="stats-label">Total Remboursé</div>
            </div>
            
            <div class="stats-card warning fade-in-up" data-delay="300">
                <div class="stats-icon">
                    <i class="bi bi-clock"></i>
                </div>
                <div class="stats-value"><?php echo $enAttente; ?></div>
                <div class="stats-label">En Attente</div>
            </div>
            
            <div class="stats-card info fade-in-up" data-delay="400">
                <div class="stats-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="stats-value">Client</div>
                <div class="stats-label">Votre Statut</div>
            </div>
        </div>
        
        <!-- Transactions Récentes -->
        <div class="transactions-section fade-in-up" data-delay="500">
            <h2 class="section-title">
                <i class="bi bi-clock-history"></i>
                Remboursements Récents
            </h2>
            
            <?php if (empty($derniersRemboursements)): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>Aucun remboursement pour le moment</h4>
                    <p>Commencez par créer votre premier remboursement pour voir votre activité ici.</p>
                    <a href="remboursement.php" class="action-button mt-3">
                        <i class="bi bi-plus-circle"></i>
                        Créer un Remboursement
                    </a>
                </div>
            <?php else: ?>
                <?php foreach ($derniersRemboursements as $remboursement): ?>
                    <div class="transaction-item">
                        <div class="transaction-info">
                            <h6><?php echo formatMoney($remboursement['montant_rembourser']); ?></h6>
                            <small>
                                <i class="bi bi-calendar3 me-1"></i>
                                <?php echo date('d/m/Y', strtotime($remboursement['date_creation'])); ?>
                            </small>
                        </div>
                        <div class="transaction-status">
                            <?php echo getStatusBadge($remboursement['statut']); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div class="text-center mt-4">
                    <a href="historique.php" class="view-all-btn">
                        <i class="bi bi-arrow-right"></i>
                        Voir tout l'historique
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle sidebar mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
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
        
        // Effet de parallaxe subtil sur le header
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const header = document.querySelector('.dashboard-header');
            if (header) {
                header.style.transform = `translateY(${scrolled * 0.1}px)`;
            }
        });
    </script>
</body>
</html>