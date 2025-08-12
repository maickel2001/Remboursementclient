<?php
require_once '../config/functions.php';
require_once '../config/database.php';
checkClient();

// Récupération des remboursements du client
try {
    $stmt = $pdo->prepare("
        SELECT * FROM remboursements 
        WHERE user_id = ? 
        ORDER BY date_creation DESC
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $remboursements = $stmt->fetchAll();
} catch (PDOException $e) {
    $remboursements = [];
}

// Filtrage par statut
$statut_filter = $_GET['statut'] ?? '';
if ($statut_filter) {
    $remboursements = array_filter($remboursements, function($remb) use ($statut_filter) {
        return $remb['statut'] === $statut_filter;
    });
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des Remboursements - RemboursePRO</title>
    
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

        /* Filters Section */
        .filters-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        .filters-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .filters-section:hover::before {
            left: 100%;
        }

        .filter-label {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .filter-select {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 16px;
            color: var(--text-primary);
            padding: 0.75rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .filter-select:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: var(--accent-primary);
            box-shadow: 0 0 0 0.2rem rgba(0, 212, 255, 0.25);
            outline: none;
        }

        .filter-select option {
            background: #1a1a2e;
            color: var(--text-primary);
        }

        /* History Container */
        .history-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .history-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .history-container:hover::before {
            left: 100%;
        }

        /* Transaction Items */
        .transaction-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .transaction-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.02), transparent);
            transition: left 0.6s ease;
        }

        .transaction-item:hover::before {
            left: 100%;
        }

        .transaction-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(0, 212, 255, 0.2);
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.1);
        }

        .transaction-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .transaction-amount {
            font-size: 2rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .transaction-date {
            color: var(--text-muted);
            font-size: 1rem;
        }

        .transaction-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .detail-item {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 12px;
            padding: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .detail-label {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1.1rem;
        }

        .transaction-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .status-badge {
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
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

        .transaction-actions {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn-outline-primary {
            background: transparent;
            border: 2px solid var(--accent-primary);
            color: var(--accent-primary);
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-outline-primary:hover {
            background: var(--gradient-accent);
            border-color: transparent;
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }

        .empty-state i {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .empty-state h4 {
            color: var(--text-secondary);
            margin-bottom: 1rem;
        }

        .empty-state p {
            font-size: 1.1rem;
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
            transform: translateY(-3px);
            box-shadow: 0 25px 50px rgba(0, 212, 255, 0.3);
            color: var(--text-primary);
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
            
            .page-header, .filters-section, .history-container {
                padding: 2rem 1.5rem;
            }
            
            .page-title {
                font-size: 2.5rem;
            }
            
            .transaction-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .transaction-details {
                grid-template-columns: 1fr;
            }
            
            .transaction-footer {
                flex-direction: column;
                align-items: flex-start;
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
            <a href="historique.php" class="nav-link active">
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
            <h1 class="page-title">Historique des Remboursements 📊</h1>
            <p class="page-subtitle">Consultez l'historique complet de vos demandes de remboursement</p>
        </div>
        
        <!-- Filtres -->
        <div class="filters-section fade-in-up" data-delay="100">
            <form method="GET" action="" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="statut_filter" class="filter-label">
                        <i class="bi bi-funnel me-2"></i>Filtrer par Statut
                    </label>
                    <select class="filter-select w-100" id="statut_filter" name="statut" onchange="this.form.submit()">
                        <option value="">Tous les statuts</option>
                        <option value="en_attente" <?php echo $statut_filter === 'en_attente' ? 'selected' : ''; ?>>En Attente</option>
                        <option value="validé" <?php echo $statut_filter === 'validé' ? 'selected' : ''; ?>>Validé</option>
                        <option value="refusé" <?php echo $statut_filter === 'refusé' ? 'selected' : ''; ?>>Refusé</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <a href="historique.php" class="btn btn-outline-primary w-100">
                        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="remboursement.php" class="action-button w-100">
                        <i class="bi bi-plus-circle me-2"></i>Nouveau Remboursement
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Historique -->
        <div class="history-container fade-in-up" data-delay="200">
            <?php if (empty($remboursements)): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h4>Aucun remboursement trouvé</h4>
                    <p>Vous n'avez pas encore effectué de demande de remboursement ou aucun remboursement ne correspond aux critères sélectionnés.</p>
                    <a href="remboursement.php" class="action-button">
                        <i class="bi bi-plus-circle me-2"></i>Créer votre Premier Remboursement
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <div class="col-12">
                        <h3 class="mb-4" style="color: var(--text-primary);">
                            <i class="bi bi-list-ul me-2"></i>
                            <?php echo count($remboursements); ?> remboursement(s) trouvé(s)
                        </h3>
                    </div>
                </div>
                
                <?php foreach ($remboursements as $remboursement): ?>
                    <div class="transaction-item">
                        <div class="transaction-header">
                            <div>
                                <div class="transaction-amount">
                                    <?php echo formatMoney($remboursement['montant_rembourser']); ?>
                                </div>
                                <div class="transaction-date">
                                    <i class="bi bi-calendar3 me-2"></i>
                                    Demande du <?php echo date('d/m/Y à H:i', strtotime($remboursement['date_creation'])); ?>
                                </div>
                            </div>
                            <div class="status-badge status-<?php echo $remboursement['statut']; ?>">
                                <i class="bi bi-<?php echo getStatusIcon($remboursement['statut']); ?>"></i>
                                <?php echo ucfirst($remboursement['statut']); ?>
                            </div>
                        </div>
                        
                        <div class="transaction-details">
                            <div class="detail-item">
                                <div class="detail-label">Montant Total</div>
                                <div class="detail-value"><?php echo formatMoney($remboursement['montant_rembourser']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Remboursement Effectué</div>
                                <div class="detail-value"><?php echo formatMoney($remboursement['remboursement_effectue']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Reste à Rembourser</div>
                                <div class="detail-value"><?php echo formatMoney($remboursement['reste_rembourser']); ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label">Moyen de Paiement</div>
                                <div class="detail-value"><?php echo formatMoyenPaiement($remboursement['moyen_paiement']); ?></div>
                            </div>
                            
                            <?php if ($remboursement['type_carte']): ?>
                                <div class="detail-item">
                                    <div class="detail-label">Type de Carte</div>
                                    <div class="detail-value"><?php echo ucfirst($remboursement['type_carte']); ?></div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($remboursement['numeros_cartes']): ?>
                                <div class="detail-item">
                                    <div class="detail-label">Cartes Utilisées</div>
                                    <div class="detail-value"><?php echo count(explode(',', $remboursement['numeros_cartes'])); ?> carte(s)</div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($remboursement['code_rechargement']): ?>
                                <div class="detail-item">
                                    <div class="detail-label">Code de Rechargement</div>
                                    <div class="detail-value"><?php echo substr($remboursement['code_rechargement'], 0, 6) . '...'; ?></div>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="transaction-footer">
                            <div class="transaction-actions">
                                <a href="#" class="btn btn-outline-primary" onclick="showTransactionDetails(<?php echo $remboursement['id']; ?>)">
                                    <i class="bi bi-eye me-2"></i>Voir les Détails
                                </a>
                                
                                <?php if ($remboursement['statut'] === 'en_attente'): ?>
                                    <a href="#" class="btn btn-outline-primary" onclick="editTransaction(<?php echo $remboursement['id']; ?>)">
                                        <i class="bi bi-pencil me-2"></i>Modifier
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <div class="transaction-info">
                                <small class="text-muted">
                                    ID: #<?php echo str_pad($remboursement['id'], 6, '0', STR_PAD_LEFT); ?>
                                </small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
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
        
        // Afficher les détails d'une transaction
        function showTransactionDetails(id) {
            alert('Fonctionnalité à venir : Affichage détaillé de la transaction #' + id);
        }
        
        // Modifier une transaction
        function editTransaction(id) {
            alert('Fonctionnalité à venir : Modification de la transaction #' + id);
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

<?php
// Fonctions utilitaires
function getStatusIcon($statut) {
    switch ($statut) {
        case 'validé':
            return 'check-circle';
        case 'en_attente':
            return 'clock';
        case 'refusé':
            return 'x-circle';
        default:
            return 'question-circle';
    }
}

function formatMoyenPaiement($moyen) {
    switch ($moyen) {
        case 'carte_recharge':
            return 'Carte de Recharge';
        case 'code_rechargement':
            return 'Code de Rechargement';
        case 'carte_bancaire':
            return 'Carte Bancaire';
        default:
            return ucfirst(str_replace('_', ' ', $moyen));
    }
}
?>