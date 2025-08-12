<?php
require_once '../config/functions.php';
checkAdmin();

// Traitement des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $user_id = (int)$_POST['user_id'];
    $action = $_POST['action'];
    
    if ($action === 'promote' || $action === 'demote') {
        $new_role = ($action === 'promote') ? 'admin' : 'client';
        
        try {
            $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ? AND id != ?");
            $stmt->execute([$new_role, $user_id, $_SESSION['user_id']]);
            
            if ($stmt->rowCount() > 0) {
                $success_message = "Rôle de l'utilisateur modifié avec succès.";
            } else {
                $error_message = "Impossible de modifier le rôle de cet utilisateur.";
            }
        } catch (PDOException $e) {
            $error_message = "Erreur lors de la modification du rôle.";
        }
    }
}

// Récupération des utilisateurs
try {
    $stmt = $pdo->query("SELECT id, nom, email, role, created_at FROM users ORDER BY created_at DESC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $error_message = "Erreur lors de la récupération des utilisateurs.";
    $users = [];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs - RemboursePRO Admin</title>
    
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
                        <a class="nav-link text-white active" href="utilisateurs.php">
                            <i class="bi bi-people me-2"></i>Utilisateurs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="settings.php">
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
                        <i class="bi bi-people me-2"></i>Gestion des Utilisateurs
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

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Total Utilisateurs</h6>
                                        <h3 class="mb-0"><?php echo count($users); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-people display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Administrateurs</h6>
                                        <h3 class="mb-0"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'admin')); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-shield-check display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Clients</h6>
                                        <h3 class="mb-0"><?php echo count(array_filter($users, fn($u) => $u['role'] === 'client')); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-person display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h6 class="card-title">Nouveaux (7j)</h6>
                                        <h3 class="mb-0"><?php echo count(array_filter($users, fn($u) => strtotime($u['created_at']) > strtotime('-7 days'))); ?></h3>
                                    </div>
                                    <div class="align-self-center">
                                        <i class="bi bi-calendar-plus display-6"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-table me-2"></i>Liste des Utilisateurs
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Rôle</th>
                                        <th>Date d'inscription</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-secondary">#<?php echo $user['id']; ?></span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <?php echo strtoupper(substr($user['nom'], 0, 1)); ?>
                                                    </div>
                                                    <span class="fw-bold"><?php echo htmlspecialchars($user['nom']); ?></span>
                                                </div>
                                            </td>
                                            <td>
                                                <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>" class="text-decoration-none">
                                                    <?php echo htmlspecialchars($user['email']); ?>
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($user['role'] === 'admin'): ?>
                                                    <span class="badge bg-danger">
                                                        <i class="bi bi-shield-check me-1"></i>Administrateur
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-info">
                                                        <i class="bi bi-person me-1"></i>Client
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                                    <div class="btn-group" role="group">
                                                        <?php if ($user['role'] === 'client'): ?>
                                                            <form method="POST" class="d-inline" onsubmit="return confirm('Promouvoir cet utilisateur en administrateur ?')">
                                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                                <input type="hidden" name="action" value="promote">
                                                                <button type="submit" class="btn btn-success btn-sm" title="Promouvoir en admin">
                                                                    <i class="bi bi-arrow-up-circle"></i>
                                                                </button>
                                                            </form>
                                                        <?php else: ?>
                                                            <form method="POST" class="d-inline" onsubmit="return confirm('Rétrograder cet utilisateur en client ?')">
                                                                <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                                <input type="hidden" name="action" value="demote">
                                                                <button type="submit" class="btn btn-warning btn-sm" title="Rétrograder en client">
                                                                    <i class="bi bi-arrow-down-circle"></i>
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="text-muted small">Vous</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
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