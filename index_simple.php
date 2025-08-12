<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RemboursePRO - Accueil Simple</title>
    
    <!-- Bootstrap 5.3.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-currency-exchange me-2"></i>RemboursePRO
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#services">Services</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Connexion</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-primary btn-sm ms-2" href="register.php">Inscription</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Section Hero -->
    <section id="accueil" class="bg-primary text-white py-5">
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-4">
                        Gestion Professionnelle des Remboursements
                    </h1>
                    <p class="lead mb-4">
                        Plateforme sécurisée et transparente pour gérer vos remboursements en toute simplicité.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="register.php" class="btn btn-light btn-lg">
                            <i class="bi bi-person-plus me-2"></i>Commencer
                        </a>
                        <a href="#services" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-info-circle me-2"></i>En savoir plus
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Services -->
    <section id="services" class="py-5">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-3">Nos Services</h2>
                    <p class="lead text-muted">
                        Découvrez pourquoi RemboursePRO est la solution idéale
                    </p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-shield-check text-primary display-4 mb-3"></i>
                            <h4 class="fw-bold mb-3">Sécurité Maximale</h4>
                            <p class="text-muted">
                                Vos données sont protégées par des protocoles de sécurité avancés.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-lightning text-primary display-4 mb-3"></i>
                            <h4 class="fw-bold mb-3">Rapidité d'Exécution</h4>
                            <p class="text-muted">
                                Traitement ultra-rapide de vos demandes avec validation en temps réel.
                            </p>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <i class="bi bi-headset text-primary display-4 mb-3"></i>
                            <h4 class="fw-bold mb-3">Support Premium</h4>
                            <p class="text-muted">
                                Équipe dédiée disponible 24/7 pour vous accompagner.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Contact -->
    <section class="bg-light py-5">
        <div class="container">
            <div class="row text-center">
                <div class="col-lg-8 mx-auto">
                    <h2 class="display-5 fw-bold mb-3">Contactez-nous</h2>
                    <p class="lead text-muted mb-4">
                        Une question ? Notre équipe est là pour vous aider
                    </p>
                    
                    <div class="row g-4">
                        <div class="col-md-4">
                            <i class="bi bi-envelope text-primary display-6 mb-3"></i>
                            <h5>Email</h5>
                            <p>contact@remboursepro.com</p>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-telephone text-primary display-6 mb-3"></i>
                            <h5>Téléphone</h5>
                            <p>+33 1 23 45 67 89</p>
                        </div>
                        <div class="col-md-4">
                            <i class="bi bi-clock text-primary display-6 mb-3"></i>
                            <h5>Horaires</h5>
                            <p>24h/24, 7j/7</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">
                        <i class="bi bi-currency-exchange me-2"></i>RemboursePRO
                    </h5>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2024 RemboursePRO. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Smooth scrolling simple
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>