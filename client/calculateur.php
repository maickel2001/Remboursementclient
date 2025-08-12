<?php
require_once '../config/functions.php';
require_once '../config/database.php';
checkClient();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculateur de Remboursement - RemboursePRO</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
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

        /* Calculator Section */
        .calculator-section {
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

        .calculator-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .calculator-section:hover::before {
            left: 100%;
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

        /* Results Cards */
        .results-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin: 2rem 0;
        }

        .result-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .result-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.05), transparent);
            transition: left 0.6s ease;
        }

        .result-card:hover::before {
            left: 100%;
        }

        .result-card:hover {
            transform: translateY(-5px);
            border-color: rgba(0, 212, 255, 0.3);
            box-shadow: 0 20px 40px rgba(0, 212, 255, 0.15);
        }

        .result-card.primary { border-left: 4px solid var(--accent-primary); }
        .result-card.success { border-left: 4px solid #10b981; }
        .result-card.warning { border-left: 4px solid #f59e0b; }

        .result-icon {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--text-primary);
            margin: 0 auto 1rem;
            transition: all 0.3s ease;
        }

        .result-card.primary .result-icon { background: var(--gradient-accent); }
        .result-card.success .result-icon { background: var(--gradient-success); }
        .result-card.warning .result-icon { background: var(--gradient-warning); }

        .result-card:hover .result-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .result-value {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
        }

        .result-label {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 1rem;
        }

        /* Chart Section */
        .chart-section {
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

        .chart-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .chart-section:hover::before {
            left: 100%;
        }

        .chart-container {
            position: relative;
            height: 400px;
            margin: 2rem 0;
        }

        /* History Section */
        .history-section {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2.5rem;
            position: relative;
            overflow: hidden;
        }

        .history-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.03), transparent);
            transition: left 0.8s ease;
        }

        .history-section:hover::before {
            left: 100%;
        }

        .history-item {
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

        .history-item:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(0, 212, 255, 0.2);
            transform: translateX(5px);
        }

        .history-info h6 {
            color: var(--text-primary);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .history-info small {
            color: var(--text-muted);
        }

        .history-actions {
            display: flex;
            gap: 0.5rem;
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

        .btn-outline-success {
            background: transparent;
            border: 2px solid #10b981;
            color: #10b981;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-success:hover {
            background: var(--gradient-success);
            border-color: transparent;
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        .btn-outline-warning {
            background: transparent;
            border: 2px solid #f59e0b;
            color: #f59e0b;
            border-radius: 50px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-outline-warning:hover {
            background: var(--gradient-warning);
            border-color: transparent;
            color: var(--text-primary);
            transform: translateY(-2px);
        }

        /* Empty State */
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
            
            .page-header, .calculator-section, .chart-section, .history-section {
                padding: 2rem 1.5rem;
            }
            
            .page-title {
                font-size: 2.5rem;
            }
            
            .results-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-container {
                height: 300px;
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
            <a href="calculateur.php" class="nav-link active">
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
            <h1 class="page-title">Calculateur de Remboursement 🧮</h1>
            <p class="page-subtitle">Simulez vos remboursements et visualisez la répartition des montants</p>
        </div>
        
        <!-- Section Calculateur -->
        <div class="calculator-section fade-in-up" data-delay="100">
            <h3 class="mb-4" style="color: var(--text-primary);">
                <i class="bi bi-calculator me-2"></i>Paramètres de Calcul
            </h3>
            
            <form id="calculatorForm" class="row g-4">
                <div class="col-md-6">
                    <label for="montant_total" class="form-label">
                        <i class="bi bi-currency-euro me-2"></i>Montant Total à Rembourser *
                    </label>
                    <input type="number" 
                           class="form-control form-control-lg" 
                           id="montant_total" 
                           step="0.01" 
                           min="0" 
                           required
                           oninput="calculerRemboursement()">
                </div>
                
                <div class="col-md-6">
                    <label for="remboursement_effectue" class="form-label">
                        <i class="bi bi-check-circle me-2"></i>Remboursement Effectué *
                    </label>
                    <input type="number" 
                           class="form-control form-control-lg" 
                           id="remboursement_effectue" 
                           step="0.01" 
                           min="0" 
                           required
                           oninput="calculerRemboursement()">
                </div>
            </form>
            
            <!-- Résultats du calcul -->
            <div class="results-grid" id="resultsGrid" style="display: none;">
                <div class="result-card primary">
                    <div class="result-icon">
                        <i class="bi bi-currency-exchange"></i>
                    </div>
                    <div class="result-value" id="totalARembourser">0,00 €</div>
                    <div class="result-label">Total à Rembourser</div>
                </div>
                
                <div class="result-card success">
                    <div class="result-icon">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="result-value" id="rembEffectue">0,00 €</div>
                    <div class="result-label">Remboursement Effectué</div>
                </div>
                
                <div class="result-card warning">
                    <div class="result-icon">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div class="result-value" id="resteARembourser">0,00 €</div>
                    <div class="result-label">Reste à Rembourser</div>
                </div>
            </div>
            
            <!-- Actions -->
            <div class="text-center mt-4" id="actionsSection" style="display: none;">
                <button type="button" class="btn btn-primary btn-lg me-3" onclick="effectuerRemboursement()">
                    <i class="bi bi-plus-circle me-2"></i>Effectuer un Remboursement
                </button>
                <button type="button" class="btn btn-outline-success btn-lg me-3" onclick="sauvegarderSimulation()">
                    <i class="bi bi-save me-2"></i>Sauvegarder
                </button>
                <button type="button" class="btn btn-outline-warning btn-lg" onclick="exporterPDF()">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Exporter PDF
                </button>
            </div>
        </div>
        
        <!-- Section Graphique -->
        <div class="chart-section fade-in-up" data-delay="200">
            <h3 class="mb-4" style="color: var(--text-primary);">
                <i class="bi bi-pie-chart me-2"></i>Répartition du Remboursement
            </h3>
            
            <div class="chart-container">
                <canvas id="remboursementsChart"></canvas>
            </div>
        </div>
        
        <!-- Section Historique -->
        <div class="history-section fade-in-up" data-delay="300">
            <h3 class="mb-4" style="color: var(--text-primary);">
                <i class="bi bi-clock-history me-2"></i>Historique des Simulations
            </h3>
            
            <div id="historyContainer">
                <!-- L'historique sera généré ici -->
            </div>
        </div>
    </div>

    <!-- Formulaire caché pour l'export PDF -->
    <form id="exportForm" method="POST" action="export_pdf.php" style="display: none;">
        <input type="hidden" name="montant_total" id="export_montant_total">
        <input type="hidden" name="remboursement_effectue" id="export_remboursement_effectue">
        <input type="hidden" name="reste_rembourser" id="export_reste_rembourser">
        <input type="hidden" name="date_simulation" id="export_date_simulation">
    </form>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Variables globales
        let chart = null;
        let simulationHistory = JSON.parse(localStorage.getItem('simulationHistory') || '[]');
        
        // Toggle sidebar mobile
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
        }
        
        // Calcul automatique
        function calculerRemboursement() {
            const montantTotal = parseFloat(document.getElementById('montant_total').value) || 0;
            const remboursementEffectue = parseFloat(document.getElementById('remboursement_effectue').value) || 0;
            
            if (montantTotal > 0 || remboursementEffectue > 0) {
                const resteARembourser = Math.max(0, montantTotal - remboursementEffectue);
                
                document.getElementById('totalARembourser').textContent = formatMoney(montantTotal);
                document.getElementById('remboursement_effectue').textContent = formatMoney(remboursementEffectue);
                document.getElementById('resteARembourser').textContent = formatMoney(resteARembourser);
                
                document.getElementById('resultsGrid').style.display = 'grid';
                document.getElementById('actionsSection').style.display = 'block';
                
                updateChart(montantTotal, remboursementEffectue, resteARembourser);
            } else {
                document.getElementById('resultsGrid').style.display = 'none';
                document.getElementById('actionsSection').style.display = 'none';
            }
        }
        
        // Mise à jour du graphique
        function updateChart(total, effectue, reste) {
            const ctx = document.getElementById('remboursementsChart').getContext('2d');
            
            if (chart) {
                chart.destroy();
            }
            
            chart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Remboursement Effectué', 'Reste à Rembourser'],
                    datasets: [{
                        data: [effectue, reste],
                        backgroundColor: [
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(245, 158, 11, 0.8)'
                        ],
                        borderColor: [
                            'rgba(16, 185, 129, 1)',
                            'rgba(245, 158, 11, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#ffffff',
                                font: {
                                    size: 14,
                                    family: 'Inter'
                                },
                                padding: 20
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.parsed;
                                    return label + ': ' + formatMoney(value);
                                }
                            }
                        }
                    },
                    animation: {
                        animateRotate: true,
                        animateScale: true
                    }
                }
            });
        }
        
        // Sauvegarder la simulation
        function sauvegarderSimulation() {
            const montantTotal = parseFloat(document.getElementById('montant_total').value);
            const remboursementEffectue = parseFloat(document.getElementById('remboursement_effectue').value);
            const resteARembourser = Math.max(0, montantTotal - remboursementEffectue);
            
            const simulation = {
                id: Date.now(),
                montant_total: montantTotal,
                remboursement_effectue: remboursementEffectue,
                reste_rembourser: resteARembourser,
                date: new Date().toLocaleString('fr-FR'),
                timestamp: Date.now()
            };
            
            simulationHistory.unshift(simulation);
            
            // Garder seulement les 10 dernières simulations
            if (simulationHistory.length > 10) {
                simulationHistory = simulationHistory.slice(0, 10);
            }
            
            localStorage.setItem('simulationHistory', JSON.stringify(simulationHistory));
            afficherHistorique();
            
            // Notification de succès
            alert('Simulation sauvegardée avec succès !');
        }
        
        // Afficher l'historique
        function afficherHistorique() {
            const container = document.getElementById('historyContainer');
            
            if (simulationHistory.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="bi bi-inbox"></i>
                        <h4>Aucune simulation sauvegardée</h4>
                        <p>Effectuez des calculs et sauvegardez-les pour les retrouver ici.</p>
                    </div>
                `;
                return;
            }
            
            let html = '';
            simulationHistory.forEach(sim => {
                html += `
                    <div class="history-item">
                        <div class="history-info">
                            <h6>Simulation du ${sim.date}</h6>
                            <small>
                                Total: ${formatMoney(sim.montant_total)} | 
                                Effectué: ${formatMoney(sim.remboursement_effectue)} | 
                                Reste: ${formatMoney(sim.reste_rembourser)}
                            </small>
                        </div>
                        <div class="history-actions">
                            <button class="btn btn-outline-primary btn-sm" onclick="chargerSimulation(${sim.id})">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                            <button class="btn btn-outline-warning btn-sm" onclick="exporterSimulation(${sim.id})">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </button>
                            <button class="btn btn-outline-success btn-sm" onclick="supprimerSimulation(${sim.id})">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            
            container.innerHTML = html;
        }
        
        // Charger une simulation
        function chargerSimulation(id) {
            const simulation = simulationHistory.find(sim => sim.id === id);
            if (simulation) {
                document.getElementById('montant_total').value = simulation.montant_total;
                document.getElementById('remboursement_effectue').value = simulation.remboursement_effectue;
                calculerRemboursement();
            }
        }
        
        // Supprimer une simulation
        function supprimerSimulation(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette simulation ?')) {
                simulationHistory = simulationHistory.filter(sim => sim.id !== id);
                localStorage.setItem('simulationHistory', JSON.stringify(simulationHistory));
                afficherHistorique();
            }
        }
        
        // Effectuer un remboursement
        function effectuerRemboursement() {
            window.location.href = 'remboursement.php';
        }
        
        // Exporter en PDF
        function exporterPDF() {
            const montantTotal = parseFloat(document.getElementById('montant_total').value);
            const remboursementEffectue = parseFloat(document.getElementById('remboursement_effectue').value);
            const resteARembourser = Math.max(0, montantTotal - remboursementEffectue);
            
            // Remplir le formulaire caché
            document.getElementById('export_montant_total').value = montantTotal;
            document.getElementById('export_remboursement_effectue').value = remboursementEffectue;
            document.getElementById('export_reste_rembourser').value = resteARembourser;
            document.getElementById('export_date_simulation').value = new Date().toLocaleString('fr-FR');
            
            // Soumettre le formulaire
            document.getElementById('exportForm').submit();
        }
        
        // Exporter une simulation spécifique
        function exporterSimulation(id) {
            const simulation = simulationHistory.find(sim => sim.id === id);
            if (simulation) {
                document.getElementById('export_montant_total').value = simulation.montant_total;
                document.getElementById('export_remboursement_effectue').value = simulation.remboursement_effectue;
                document.getElementById('export_reste_rembourser').value = simulation.reste_rembourser;
                document.getElementById('export_date_simulation').value = simulation.date;
                
                document.getElementById('exportForm').submit();
            }
        }
        
        // Formatage de l'argent
        function formatMoney(amount) {
            return new Intl.NumberFormat('fr-FR', {
                style: 'currency',
                currency: 'EUR'
            }).format(amount);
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
        
        // Initialisation
        document.addEventListener('DOMContentLoaded', function() {
            afficherHistorique();
        });
    </script>
</body>
</html>