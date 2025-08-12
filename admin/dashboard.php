<?php
require_once '../config/functions.php';
checkAdmin();

// Récupération des statistiques globales
try {
    require_once '../config/database.php';
    
    // Total des clients
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM users WHERE role = 'client'");
    $stmt->execute();
    $totalClients = $stmt->fetch()['total'];
    
    // Total des remboursements
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM remboursements");
    $stmt->execute();
    $totalRemboursements = $stmt->fetch()['total'];
    
    // Montant total remboursé
    $stmt = $pdo->prepare("SELECT SUM(montant_rembourser) as total FROM remboursements WHERE statut = 'valide'");
    $stmt->execute();
    $totalMontant = $stmt->fetch()['total'] ?? 0;
    
    // Remboursements en attente
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM remboursements WHERE statut = 'en_attente'");
    $stmt->execute();
    $enAttente = $stmt->fetch()['total'];
    
    // Derniers remboursements
    $stmt = $pdo->prepare("
        SELECT r.*, u.nom as client_nom, u.email as client_email 
        FROM remboursements r 
        JOIN users u ON r.user_id = u.id 
        ORDER BY r.date_creation DESC 
        LIMIT 5
    ");
    $stmt->execute();
    $derniersRemboursements = $stmt->fetchAll();
    
    // Statistiques par mois pour le graphique
    $stmt = $pdo->prepare("
        SELECT DATE_FORMAT(date_creation, '%Y-%m') as mois, 
               COUNT(*) as total_remboursements,
               SUM(montant_rembourser) as total_montant
        FROM remboursements 
        WHERE date_creation >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
        GROUP BY DATE_FORMAT(date_creation, '%Y-%m')
        ORDER BY mois
    ");
    $stmt->execute();
    $statsMensuelles = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = 'Erreur lors du chargement des données.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - RemboursePRO</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <style>
        .admin-container {
            background: #f8fafc;
            min-height: 100vh;
        }
        
        .sidebar {
            background: white;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            z-index: 1000;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 2rem;
        }
        
        .sidebar-header {
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: white;
            padding: 2rem 1.5rem;
            text-align: center;
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .sidebar-nav .nav-link {
            color: #6b7280;
            padding: 0.75rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background: #f3f4f6;
            color: #dc2626;
            border-left-color: #dc2626;
        }
        
        .sidebar-nav .nav-link i {
            width: 20px;
            margin-right: 0.75rem;
        }
        
        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 1rem;
        }
        
        .stats-icon.primary { background: linear-gradient(135deg, #6366f1, #4f46e5); }
        .stats-icon.success { background: linear-gradient(135deg, #10b981, #059669); }
        .stats-icon.warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
        .stats-icon.danger { background: linear-gradient(135deg, #dc2626, #b91c1c); }
        
        .recent-remboursements {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .chart-container {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .mobile-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1001;
            background: #dc2626;
            border: none;
            color: white;
            padding: 0.5rem;
            border-radius: 5px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: block !important;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <i class="bi bi-shield-check" style="font-size: 2rem; margin-bottom: 1rem;"></i>
                <h5 class="mb-0">RemboursePRO</h5>
                <small class="text-white-50">Administration</small>
            </div>
            
            <nav class="sidebar-nav">
                <a href="dashboard.php" class="nav-link active">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
                <a href="remboursements.php" class="nav-link">
                    <i class="bi bi-list-check"></i>Gestion Remboursements
                </a>
                <a href="utilisateurs.php" class="nav-link">
                    <i class="bi bi-people"></i>Gestion Utilisateurs
                </a>
                <a href="settings.php" class="nav-link">
                    <i class="bi bi-gear"></i>Paramètres
                </a>
                <hr>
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-1">Dashboard Administrateur</h1>
                    <p class="text-muted">Vue d'ensemble de la plateforme RemboursePRO</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="remboursements.php" class="btn btn-primary">
                        <i class="bi bi-list-check me-2"></i>Gérer les Remboursements
                    </a>
                    <a href="utilisateurs.php" class="btn btn-outline-primary">
                        <i class="bi bi-people me-2"></i>Gérer les Utilisateurs
                    </a>
                </div>
            </div>
            
            <!-- Statistiques -->
            <div class="row g-4 mb-4">
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon primary">
                            <i class="bi bi-people"></i>
                        </div>
                        <h3 class="mb-1"><?php echo $totalClients; ?></h3>
                        <p class="text-muted mb-0">Total Clients</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon success">
                            <i class="bi bi-currency-exchange"></i>
                        </div>
                        <h3 class="mb-1"><?php echo $totalRemboursements; ?></h3>
                        <p class="text-muted mb-0">Total Remboursements</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon warning">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h3 class="mb-1"><?php echo $enAttente; ?></h3>
                        <p class="text-muted mb-0">En Attente</p>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="stats-card">
                        <div class="stats-icon danger">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <h3 class="mb-1"><?php echo formatMoney($totalMontant); ?></h3>
                        <p class="text-muted mb-0">Total Remboursé</p>
                    </div>
                </div>
            </div>
            
            <div class="row g-4">
                <!-- Graphique des remboursements -->
                <div class="col-lg-8">
                    <div class="chart-container">
                        <h5 class="mb-3">Évolution des Remboursements (6 derniers mois)</h5>
                        <canvas id="remboursementsChart" height="100"></canvas>
                    </div>
                </div>
                
                <!-- Remboursements récents -->
                <div class="col-lg-4">
                    <div class="recent-remboursements">
                        <h5 class="mb-3">Derniers Remboursements</h5>
                        <?php if (empty($derniersRemboursements)): ?>
                            <p class="text-muted text-center py-4">
                                <i class="bi bi-inbox" style="font-size: 2rem;"></i><br>
                                Aucun remboursement pour le moment
                            </p>
                        <?php else: ?>
                            <?php foreach ($derniersRemboursements as $remboursement): ?>
                                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                    <div>
                                        <h6 class="mb-1"><?php echo htmlspecialchars($remboursement['client_nom']); ?></h6>
                                        <small class="text-muted">
                                            <?php echo formatMoney($remboursement['montant_rembourser']); ?> - 
                                            <?php echo date('d/m/Y', strtotime($remboursement['date_creation'])); ?>
                                        </small>
                                    </div>
                                    <div>
                                        <?php echo getStatusBadge($remboursement['statut']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        
                        <div class="text-center mt-3">
                            <a href="remboursements.php" class="btn btn-outline-primary btn-sm">
                                Voir tous les remboursements
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        
        // Graphique des remboursements
        const ctx = document.getElementById('remboursementsChart').getContext('2d');
        
        // Préparer les données pour le graphique
        const labels = [];
        const data = [];
        const montants = [];
        
        <?php foreach ($statsMensuelles as $stat): ?>
            labels.push('<?php echo date('M Y', strtotime($stat['mois'] . '-01')); ?>');
            data.push(<?php echo $stat['total_remboursements']; ?>);
            montants.push(<?php echo $stat['total_montant']; ?>);
        <?php endforeach; ?>
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Nombre de Remboursements',
                    data: data,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.1)',
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y'
                }, {
                    label: 'Montants (€)',
                    data: montants,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    tension: 0.4,
                    fill: false,
                    yAxisID: 'y1'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        title: {
                            display: true,
                            text: 'Nombre de Remboursements'
                        }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        title: {
                            display: true,
                            text: 'Montants (€)'
                        },
                        grid: {
                            drawOnChartArea: false,
                        },
                    }
                }
            }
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