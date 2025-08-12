<?php
require_once '../config/functions.php';
checkAdmin();

$error = '';
$success = '';

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        $remboursement_id = intval($_POST['remboursement_id']);
        $action = $_POST['action'];
        
        try {
            require_once '../config/database.php';
            
            // Récupérer les informations du remboursement
            $stmt = $pdo->prepare("SELECT r.*, u.nom as client_nom, u.email as client_email FROM remboursements r JOIN users u ON r.user_id = u.id WHERE r.id = ?");
            $stmt->execute([$remboursement_id]);
            $remboursement = $stmt->fetch();
            
            if ($remboursement) {
                $nouveau_statut = '';
                $message_email = '';
                
                switch ($action) {
                    case 'valider':
                        $nouveau_statut = 'valide';
                        $message_email = 'Votre demande de remboursement a été validée.';
                        break;
                    case 'refuser':
                        $nouveau_statut = 'refuse';
                        $message_email = 'Votre demande de remboursement a été refusée.';
                        break;
                    case 'reinitialiser':
                        $nouveau_statut = 'en_attente';
                        $message_email = 'Votre demande de remboursement a été remise en attente.';
                        break;
                }
                
                if ($nouveau_statut) {
                    // Mettre à jour le statut
                    $stmt = $pdo->prepare("UPDATE remboursements SET statut = ?, date_modification = NOW() WHERE id = ?");
                    $stmt->execute([$nouveau_statut, $remboursement_id]);
                    
                    // Envoyer un email au client
                    $email_subject = 'Mise à jour de votre demande de remboursement - RemboursePRO';
                    $email_message = "
                        <h2>Mise à jour de votre demande de remboursement</h2>
                        <p>Bonjour " . htmlspecialchars($remboursement['client_nom']) . ",</p>
                        <p>$message_email</p>
                        
                        <h3>Détails de la demande :</h3>
                        <ul>
                            <li><strong>Montant total à rembourser :</strong> " . formatMoney($remboursement['montant_rembourser']) . "</li>
                            <li><strong>Remboursement effectué :</strong> " . formatMoney($remboursement['remboursement_effectue']) . "</li>
                            <li><strong>Reste à rembourser :</strong> " . formatMoney($remboursement['reste_rembourser']) . "</li>
                            <li><strong>Nouveau statut :</strong> " . ucfirst(str_replace('_', ' ', $nouveau_statut)) . "</li>
                            <li><strong>Date de mise à jour :</strong> " . date('d/m/Y H:i') . "</li>
                        </ul>
                        
                        <p>Cordialement,<br>L'équipe RemboursePRO</p>
                    ";
                    
                    sendEmail($remboursement['client_email'], $email_subject, $email_message);
                    
                    $success = 'Le statut du remboursement a été mis à jour avec succès.';
                }
            } else {
                $error = 'Remboursement introuvable.';
            }
        } catch (PDOException $e) {
            $error = 'Erreur lors de la mise à jour du statut.';
        }
    } else {
        $error = 'Erreur de sécurité. Veuillez réessayer.';
    }
}

// Récupération des remboursements avec filtres
try {
    require_once '../config/database.php';
    
    $filtre_statut = $_GET['statut'] ?? '';
    $recherche = $_GET['recherche'] ?? '';
    
    $where_conditions = [];
    $params = [];
    
    if ($filtre_statut) {
        $where_conditions[] = "r.statut = ?";
        $params[] = $filtre_statut;
    }
    
    if ($recherche) {
        $where_conditions[] = "(u.nom LIKE ? OR u.email LIKE ? OR r.id LIKE ?)";
        $params[] = "%$recherche%";
        $params[] = "%$recherche%";
        $params[] = "%$recherche%";
    }
    
    $where_clause = !empty($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';
    
    $stmt = $pdo->prepare("
        SELECT r.*, u.nom as client_nom, u.email as client_email 
        FROM remboursements r 
        JOIN users u ON r.user_id = u.id 
        $where_clause
        ORDER BY r.date_creation DESC
    ");
    $stmt->execute($params);
    $remboursements = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = 'Erreur lors du chargement des données.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Remboursements - RemboursePRO</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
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
        
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }
        
        .filters-section {
            background: #f8fafc;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            background: #f8fafc;
            border: none;
            padding: 1rem;
            font-weight: 600;
            color: #374151;
        }
        
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #f3f4f6;
        }
        
        .btn-action {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            border-radius: 8px;
            margin: 0.25rem;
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
                <a href="dashboard.php" class="nav-link">
                    <i class="bi bi-speedometer2"></i>Dashboard
                </a>
                <a href="remboursements.php" class="nav-link active">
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
                    <h1 class="h2 mb-1">Gestion des Remboursements</h1>
                    <p class="text-muted">Gérez toutes les demandes de remboursement de la plateforme</p>
                </div>
                <a href="dashboard.php" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left me-2"></i>Retour au Dashboard
                </a>
            </div>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i><?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <div class="content-card">
                <!-- Filtres -->
                <div class="filters-section">
                    <form method="GET" action="" class="row g-3">
                        <div class="col-md-4">
                            <label for="recherche" class="form-label">Rechercher</label>
                            <input type="text" class="form-control" id="recherche" name="recherche" 
                                   placeholder="Nom, email ou ID..." 
                                   value="<?php echo htmlspecialchars($recherche ?? ''); ?>">
                        </div>
                        <div class="col-md-3">
                            <label for="statut" class="form-label">Statut</label>
                            <select class="form-select" id="statut" name="statut">
                                <option value="">Tous les statuts</option>
                                <option value="en_attente" <?php echo ($filtre_statut ?? '') === 'en_attente' ? 'selected' : ''; ?>>En attente</option>
                                <option value="valide" <?php echo ($filtre_statut ?? '') === 'valide' ? 'selected' : ''; ?>>Validé</option>
                                <option value="refuse" <?php echo ($filtre_statut ?? '') === 'refuse' ? 'selected' : ''; ?>>Refusé</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-search me-2"></i>Filtrer
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <a href="remboursements.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
                
                <!-- Tableau des remboursements -->
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Montants</th>
                                <th>Moyen de Paiement</th>
                                <th>Statut</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($remboursements)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="bi bi-inbox" style="font-size: 2rem; color: #9ca3af;"></i>
                                        <p class="mt-2 text-muted">Aucun remboursement trouvé</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($remboursements as $remboursement): ?>
                                    <tr>
                                        <td>
                                            <strong>#<?php echo $remboursement['id']; ?></strong>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo htmlspecialchars($remboursement['client_nom']); ?></strong>
                                                <br>
                                                <small class="text-muted"><?php echo htmlspecialchars($remboursement['client_email']); ?></small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong>Total: <?php echo formatMoney($remboursement['montant_rembourser']); ?></strong>
                                                <br>
                                                <small class="text-muted">
                                                    Effectué: <?php echo formatMoney($remboursement['remboursement_effectue']); ?>
                                                    <br>
                                                    Reste: <?php echo formatMoney($remboursement['reste_rembourser']); ?>
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div>
                                                <strong><?php echo ucfirst(str_replace('_', ' ', $remboursement['moyen_paiement'])); ?></strong>
                                                <?php if ($remboursement['type_carte']): ?>
                                                    <br>
                                                    <small class="text-muted"><?php echo ucfirst($remboursement['type_carte']); ?></small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php echo getStatusBadge($remboursement['statut']); ?>
                                        </td>
                                        <td>
                                            <small>
                                                <?php echo date('d/m/Y H:i', strtotime($remboursement['date_creation'])); ?>
                                            </small>
                                        </td>
                                        <td>
                                            <form method="POST" action="" style="display: inline;">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <input type="hidden" name="remboursement_id" value="<?php echo $remboursement['id']; ?>">
                                                
                                                <?php if ($remboursement['statut'] === 'en_attente'): ?>
                                                    <button type="submit" name="action" value="valider" 
                                                            class="btn btn-success btn-action" 
                                                            onclick="return confirm('Valider ce remboursement ?')">
                                                        <i class="bi bi-check-circle"></i> Valider
                                                    </button>
                                                    <button type="submit" name="action" value="refuser" 
                                                            class="btn btn-danger btn-action" 
                                                            onclick="return confirm('Refuser ce remboursement ?')">
                                                        <i class="bi bi-x-circle"></i> Refuser
                                                    </button>
                                                <?php elseif ($remboursement['statut'] === 'valide'): ?>
                                                    <button type="submit" name="action" value="reinitialiser" 
                                                            class="btn btn-warning btn-action" 
                                                            onclick="return confirm('Remettre en attente ce remboursement ?')">
                                                        <i class="bi bi-arrow-clockwise"></i> Réinitialiser
                                                    </button>
                                                <?php elseif ($remboursement['statut'] === 'refuse'): ?>
                                                    <button type="submit" name="action" value="reinitialiser" 
                                                            class="btn btn-warning btn-action" 
                                                            onclick="return confirm('Remettre en attente ce remboursement ?')">
                                                        <i class="bi bi-arrow-clockwise"></i> Réinitialiser
                                                    </button>
                                                <?php endif; ?>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <!-- Statistiques des filtres -->
                <?php if (!empty($remboursements)): ?>
                    <div class="mt-4 p-3 bg-light rounded">
                        <div class="row text-center">
                            <div class="col-md-3">
                                <h6 class="text-muted">Total Affiché</h6>
                                <h4 class="fw-bold text-primary"><?php echo count($remboursements); ?></h4>
                            </div>
                            <div class="col-md-3">
                                <h6 class="text-muted">En Attente</h6>
                                <h4 class="fw-bold text-warning">
                                    <?php echo count(array_filter($remboursements, fn($r) => $r['statut'] === 'en_attente')); ?>
                                </h4>
                            </div>
                            <div class="col-md-3">
                                <h6 class="text-muted">Validés</h6>
                                <h4 class="fw-bold text-success">
                                    <?php echo count(array_filter($remboursements, fn($r) => $r['statut'] === 'valide')); ?>
                                </h4>
                            </div>
                            <div class="col-md-3">
                                <h6 class="text-muted">Refusés</h6>
                                <h4 class="fw-bold text-danger">
                                    <?php echo count(array_filter($remboursements, fn($r) => $r['statut'] === 'refuse')); ?>
                                </h4>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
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
        
        // Auto-submit des filtres après un délai
        let searchTimeout;
        document.getElementById('recherche').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.form.submit();
            }, 500);
        });
    </script>
</body>
</html>