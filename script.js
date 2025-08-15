// Configuration globale
const CONFIG = {
    currency: 'FCFA',
    animationDuration: 300,
    chartColors: {
        primary: '#667eea',
        secondary: '#764ba2',
        success: '#28a745',
        danger: '#dc3545',
        warning: '#ffc107',
        info: '#17a2b8'
    }
};

// Classe principale du dashboard
class FinancialDashboard {
    constructor() {
        this.currentPeriod = 'month';
        this.chart = null;
        this.init();
    }

    init() {
        this.setupNavigation();
        this.setupCharts();
        this.setupAnimations();
        this.setupInteractivity();
        this.startRealTimeUpdates();
    }

    // Configuration de la navigation
    setupNavigation() {
        const navToggle = document.querySelector('.nav-toggle');
        const navMenu = document.querySelector('.nav-menu');
        const navLinks = document.querySelectorAll('.nav-link');

        // Toggle du menu mobile
        if (navToggle) {
            navToggle.addEventListener('click', () => {
                navToggle.classList.toggle('active');
                navMenu.classList.toggle('active');
            });
        }

        // Navigation active
        navLinks.forEach(link => {
            link.addEventListener('click', () => {
                navLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                
                // Fermer le menu mobile après clic
                if (navMenu.classList.contains('active')) {
                    navMenu.classList.remove('active');
                    navToggle.classList.remove('active');
                }
            });
        });

        // Fermer le menu en cliquant à l'extérieur
        document.addEventListener('click', (e) => {
            if (!e.target.closest('.navbar')) {
                navMenu.classList.remove('active');
                navToggle.classList.remove('active');
            }
        });
    }

    // Configuration des graphiques
    setupCharts() {
        const chartCanvas = document.getElementById('financeChart');
        if (!chartCanvas) return;

        const ctx = chartCanvas.getContext('2d');
        
        // Données du graphique
        const chartData = this.getChartData(this.currentPeriod);
        
        this.chart = new Chart(ctx, {
            type: 'line',
            data: chartData,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: CONFIG.chartColors.primary,
                        borderWidth: 1,
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: (context) => {
                                return `${context.parsed.y.toLocaleString()} ${CONFIG.currency}`;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6c757d',
                            font: {
                                size: 12
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: '#e9ecef',
                            borderDash: [5, 5]
                        },
                        ticks: {
                            color: '#6c757d',
                            font: {
                                size: 12
                            },
                            callback: (value) => {
                                return `${(value / 1000000).toFixed(1)}M`;
                            }
                        }
                    }
                },
                elements: {
                    line: {
                        tension: 0.4,
                        borderWidth: 3,
                        borderColor: CONFIG.chartColors.primary
                    },
                    point: {
                        radius: 6,
                        backgroundColor: CONFIG.chartColors.primary,
                        borderColor: '#fff',
                        borderWidth: 2,
                        hoverRadius: 8
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                }
            }
        });

        // Contrôles du graphique
        this.setupChartControls();
    }

    // Configuration des contrôles du graphique
    setupChartControls() {
        const chartBtns = document.querySelectorAll('.chart-btn');
        
        chartBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Retirer la classe active de tous les boutons
                chartBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                // Mettre à jour la période
                this.currentPeriod = btn.dataset.period;
                
                // Mettre à jour le graphique avec animation
                this.updateChart();
            });
        });
    }

    // Mise à jour du graphique
    updateChart() {
        if (!this.chart) return;

        const newData = this.getChartData(this.currentPeriod);
        
        // Animation de transition
        this.chart.data.labels = newData.labels;
        this.chart.data.datasets[0].data = newData.datasets[0].data;
        
        this.chart.update('active');
    }

    // Données du graphique par période
    getChartData(period) {
        const data = {
            month: {
                labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
                datasets: [{
                    label: 'Solde',
                    data: [17500000, 18200000, 18800000, 19000000],
                    fill: true,
                    backgroundColor: 'rgba(102, 126, 234, 0.1)'
                }]
            },
            quarter: {
                labels: ['Jan', 'Fév', 'Mar'],
                datasets: [{
                    label: 'Solde',
                    data: [16500000, 17800000, 19000000],
                    fill: true,
                    backgroundColor: 'rgba(102, 126, 234, 0.1)'
                }]
            },
            year: {
                labels: ['Q1', 'Q2', 'Q3', 'Q4'],
                datasets: [{
                    label: 'Solde',
                    data: [15000000, 17000000, 18500000, 19000000],
                    fill: true,
                    backgroundColor: 'rgba(102, 126, 234, 0.1)'
                }]
            }
        };

        return data[period] || data.month;
    }

    // Configuration des animations
    setupAnimations() {
        // Animation des cartes de statistiques
        this.animateStatCards();
        
        // Animation des barres de progression
        this.animateProgressBars();
        
        // Animation du solde
        this.animateBalance();
    }

    // Animation des cartes de statistiques
    animateStatCards() {
        const statCards = document.querySelectorAll('.stat-card');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }, index * 100);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        statCards.forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(30px)';
            card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(card);
        });
    }

    // Animation des barres de progression
    animateProgressBars() {
        const progressBars = document.querySelectorAll('.progress-fill');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const width = entry.target.style.width;
                    entry.target.style.width = '0%';
                    
                    setTimeout(() => {
                        entry.target.style.width = width;
                    }, 300);
                }
            });
        }, {
            threshold: 0.5
        });

        progressBars.forEach(bar => observer.observe(bar));
    }

    // Animation du solde
    animateBalance() {
        const balanceElement = document.querySelector('.balance-amount');
        if (!balanceElement) return;

        const finalAmount = 19000000;
        const duration = 2000;
        const steps = 60;
        const increment = finalAmount / steps;
        let currentAmount = 0;
        let step = 0;

        const timer = setInterval(() => {
            step++;
            currentAmount += increment;
            
            if (step >= steps) {
                currentAmount = finalAmount;
                clearInterval(timer);
            }
            
            balanceElement.textContent = Math.floor(currentAmount).toLocaleString();
        }, duration / steps);
    }

    // Configuration de l'interactivité
    setupInteractivity() {
        // Hover effects pour les cartes
        this.setupHoverEffects();
        
        // Animations au scroll
        this.setupScrollAnimations();
        
        // Gestion des objectifs
        this.setupGoalsInteraction();
    }

    // Effets de survol
    setupHoverEffects() {
        const interactiveElements = document.querySelectorAll('.stat-card, .goal-card, .activity-item');
        
        interactiveElements.forEach(element => {
            element.addEventListener('mouseenter', () => {
                element.style.transform = 'translateY(-5px) scale(1.02)';
            });
            
            element.addEventListener('mouseleave', () => {
                element.style.transform = 'translateY(0) scale(1)';
            });
        });
    }

    // Animations au scroll
    setupScrollAnimations() {
        const animatedElements = document.querySelectorAll('.chart-section, .recent-activity, .goals-section');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        });

        animatedElements.forEach(element => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
            observer.observe(element);
        });
    }

    // Interaction avec les objectifs
    setupGoalsInteraction() {
        const addGoalBtn = document.querySelector('.add-goal-btn');
        const goalCards = document.querySelectorAll('.goal-card');
        
        if (addGoalBtn) {
            addGoalBtn.addEventListener('click', () => {
                this.showAddGoalModal();
            });
        }
        
        goalCards.forEach(card => {
            card.addEventListener('click', () => {
                this.showGoalDetails(card);
            });
        });
    }

    // Modal d'ajout d'objectif
    showAddGoalModal() {
        const modal = document.createElement('div');
        modal.className = 'modal-overlay';
        modal.innerHTML = `
            <div class="modal">
                <div class="modal-header">
                    <h3>Ajouter un objectif</h3>
                    <button class="modal-close">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="goalForm">
                        <div class="form-group">
                            <label>Nom de l'objectif</label>
                            <input type="text" name="goalName" required>
                        </div>
                        <div class="form-group">
                            <label>Montant cible (FCFA)</label>
                            <input type="number" name="targetAmount" required>
                        </div>
                        <div class="form-group">
                            <label>Date limite</label>
                            <input type="date" name="deadline" required>
                        </div>
                        <button type="submit" class="btn-primary">Créer l'objectif</button>
                    </form>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Fermer la modal
        modal.querySelector('.modal-close').addEventListener('click', () => {
            modal.remove();
        });
        
        // Fermer en cliquant à l'extérieur
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.remove();
            }
        });
        
        // Gestion du formulaire
        modal.querySelector('#goalForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.createGoal(new FormData(e.target));
            modal.remove();
        });
    }

    // Créer un objectif
    createGoal(formData) {
        const goalName = formData.get('goalName');
        const targetAmount = parseInt(formData.get('targetAmount'));
        const deadline = formData.get('deadline');
        
        // Ici vous pourriez envoyer les données à votre backend
        console.log('Nouvel objectif créé:', { goalName, targetAmount, deadline });
        
        // Ajouter l'objectif à l'interface
        this.addGoalToInterface(goalName, targetAmount, deadline);
    }

    // Ajouter un objectif à l'interface
    addGoalToInterface(name, amount, deadline) {
        const goalsGrid = document.querySelector('.goals-grid');
        if (!goalsGrid) return;
        
        const goalCard = document.createElement('div');
        goalCard.className = 'goal-card';
        goalCard.innerHTML = `
            <div class="goal-header">
                <h4>${name}</h4>
                <span class="goal-status active">En cours</span>
            </div>
            <div class="goal-progress">
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 0%"></div>
                </div>
                <div class="progress-text">0% atteint</div>
            </div>
            <div class="goal-amounts">
                <span>0 / ${amount.toLocaleString()} FCFA</span>
            </div>
        `;
        
        goalsGrid.appendChild(goalCard);
        
        // Animation d'apparition
        goalCard.style.opacity = '0';
        goalCard.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            goalCard.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            goalCard.style.opacity = '1';
            goalCard.style.transform = 'translateY(0)';
        }, 100);
    }

    // Détails d'un objectif
    showGoalDetails(goalCard) {
        const goalName = goalCard.querySelector('h4').textContent;
        const goalAmount = goalCard.querySelector('.goal-amounts span').textContent;
        
        alert(`Détails de l'objectif: ${goalName}\n${goalAmount}`);
    }

    // Mises à jour en temps réel
    startRealTimeUpdates() {
        // Mise à jour du solde toutes les 30 secondes
        setInterval(() => {
            this.updateBalance();
        }, 30000);
        
        // Mise à jour des statistiques toutes les minutes
        setInterval(() => {
            this.updateStats();
        }, 60000);
    }

    // Mise à jour du solde
    updateBalance() {
        const balanceElement = document.querySelector('.balance-amount');
        if (!balanceElement) return;
        
        // Simulation de petites variations
        const currentBalance = parseInt(balanceElement.textContent.replace(/,/g, ''));
        const variation = (Math.random() - 0.5) * 100000; // ±50,000 FCFA
        const newBalance = Math.max(0, currentBalance + variation);
        
        // Animation de mise à jour
        balanceElement.style.transform = 'scale(1.05)';
        balanceElement.style.color = variation > 0 ? '#28a745' : '#dc3545';
        
        setTimeout(() => {
            balanceElement.textContent = newBalance.toLocaleString();
            balanceElement.style.transform = 'scale(1)';
            balanceElement.style.color = '';
        }, 300);
    }

    // Mise à jour des statistiques
    updateStats() {
        const statAmounts = document.querySelectorAll('.stat-amount');
        
        statAmounts.forEach(amountElement => {
            const currentAmount = parseInt(amountElement.textContent.replace(/,/g, ''));
            const variation = (Math.random() - 0.5) * 0.1; // ±10%
            const newAmount = Math.max(0, Math.floor(currentAmount * (1 + variation)));
            
            amountElement.style.transform = 'scale(1.1)';
            amountElement.style.color = variation > 0 ? '#28a745' : '#dc3545';
            
            setTimeout(() => {
                amountElement.textContent = newAmount.toLocaleString();
                amountElement.style.transform = 'scale(1)';
                amountElement.style.color = '';
            }, 300);
        });
    }
}

// Styles pour les modals
const modalStyles = document.createElement('style');
modalStyles.textContent = `
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 10000;
        animation: fadeIn 0.3s ease;
    }
    
    .modal {
        background: white;
        border-radius: 15px;
        padding: 30px;
        max-width: 500px;
        width: 90%;
        max-height: 80vh;
        overflow-y: auto;
        animation: slideIn 0.3s ease;
    }
    
    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }
    
    .modal-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #666;
    }
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
    }
    
    .form-group input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
    }
    
    .btn-primary {
        background: #667eea;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    @keyframes slideIn {
        from { transform: translateY(-20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
`;

document.head.appendChild(modalStyles);

// Initialisation du dashboard
document.addEventListener('DOMContentLoaded', () => {
    new FinancialDashboard();
});

// Gestion des erreurs
window.addEventListener('error', (e) => {
    console.error('Erreur JavaScript:', e.error);
});

// Optimisations de performance
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js')
            .then(registration => {
                console.log('Service Worker enregistré:', registration);
            })
            .catch(error => {
                console.log('Échec de l\'enregistrement du Service Worker:', error);
            });
    });
}