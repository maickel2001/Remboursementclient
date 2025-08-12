// Initialisation des animations AOS
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 1000,
        easing: 'ease-in-out',
        once: true,
        offset: 100
    });

    // Initialisation du calculateur
    initCalculateur();
    
    // Navigation smooth scroll
    initSmoothScroll();
    
    // Animation de la navbar au scroll
    initNavbarScroll();
});

// Fonctionnalités du calculateur
function initCalculateur() {
    const montantTotal = document.getElementById('montantTotal');
    const remboursementEffectue = document.getElementById('remboursementEffectue');
    
    if (montantTotal && remboursementEffectue) {
        // Calcul automatique lors de la saisie
        montantTotal.addEventListener('input', calculerRemboursement);
        remboursementEffectue.addEventListener('input', calculerRemboursement);
    }
}

function calculerRemboursement() {
    const montantTotal = parseFloat(document.getElementById('montantTotal').value) || 0;
    const remboursementEffectue = parseFloat(document.getElementById('remboursementEffectue').value) || 0;
    
    // Calcul du reste à rembourser
    const resteARembourser = Math.max(0, montantTotal - remboursementEffectue);
    
    // Mise à jour de l'affichage
    document.getElementById('totalARembourser').textContent = formatMoney(montantTotal);
    document.getElementById('rembEffectue').textContent = formatMoney(remboursementEffectue);
    document.getElementById('resteARembourser').textContent = formatMoney(resteARembourser);
    
    // Animation des résultats
    animateResults();
    
    // Sauvegarde dans localStorage
    saveCalculation(montantTotal, remboursementEffectue, resteARembourser);
}

function resetCalculateur() {
    document.getElementById('montantTotal').value = '';
    document.getElementById('remboursementEffectue').value = '';
    
    document.getElementById('totalARembourser').textContent = '0.00 €';
    document.getElementById('rembEffectue').textContent = '0.00 €';
    document.getElementById('resteARembourser').textContent = '0.00 €';
    
    // Animation de reset
    const resultSection = document.querySelector('.result-section');
    resultSection.style.transform = 'scale(0.95)';
    setTimeout(() => {
        resultSection.style.transform = 'scale(1)';
    }, 150);
}

function formatMoney(amount) {
    return new Intl.NumberFormat('fr-FR', {
        style: 'currency',
        currency: 'EUR'
    }).format(amount);
}

function animateResults() {
    const resultSection = document.querySelector('.result-section');
    resultSection.style.transform = 'scale(1.05)';
    setTimeout(() => {
        resultSection.style.transform = 'scale(1)';
    }, 200);
}

function saveCalculation(total, effectue, reste) {
    const calculations = JSON.parse(localStorage.getItem('calculations') || '[]');
    const newCalculation = {
        date: new Date().toISOString(),
        total: total,
        effectue: effectue,
        reste: reste
    };
    
    calculations.unshift(newCalculation);
    
    // Garder seulement les 10 derniers calculs
    if (calculations.length > 10) {
        calculations.pop();
    }
    
    localStorage.setItem('calculations', JSON.stringify(calculations));
}

// Navigation smooth scroll
function initSmoothScroll() {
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
}

// Animation de la navbar au scroll
function initNavbarScroll() {
    const navbar = document.querySelector('.navbar');
    
    window.addEventListener('scroll', () => {
        if (window.scrollY > 100) {
            navbar.style.background = 'rgba(31, 41, 55, 0.98)';
            navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
        } else {
            navbar.style.background = 'rgba(31, 41, 55, 0.95)';
            navbar.style.boxShadow = 'none';
        }
    });
}

// Fonction pour afficher les notifications
function showNotification(message, type = 'success') {
    // Supprimer les notifications existantes
    const existingNotifications = document.querySelectorAll('.notification');
    existingNotifications.forEach(notification => notification.remove());
    
    // Créer la nouvelle notification
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    
    // Ajouter au DOM
    document.body.appendChild(notification);
    
    // Positionner la notification
    notification.style.position = 'fixed';
    notification.style.top = '100px';
    notification.style.right = '20px';
    notification.style.zIndex = '9999';
    notification.style.minWidth = '300px';
    
    // Auto-suppression après 5 secondes
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

// Fonction pour valider les formulaires
function validateForm(formElement) {
    const inputs = formElement.querySelectorAll('input[required], select[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Fonction pour formater les montants
function formatAmount(amount) {
    return new Intl.NumberFormat('fr-FR', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
}

// Fonction pour charger les données depuis localStorage
function loadFromStorage(key) {
    try {
        return JSON.parse(localStorage.getItem(key)) || null;
    } catch (e) {
        console.error('Erreur lors du chargement depuis localStorage:', e);
        return null;
    }
}

// Fonction pour sauvegarder dans localStorage
function saveToStorage(key, data) {
    try {
        localStorage.setItem(key, JSON.stringify(data));
        return true;
    } catch (e) {
        console.error('Erreur lors de la sauvegarde dans localStorage:', e);
        return false;
    }
}

// Fonction pour afficher un loader
function showLoader(element) {
    element.classList.add('loading');
}

function hideLoader(element) {
    element.classList.remove('loading');
}

// Fonction pour faire défiler vers le haut
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// Bouton retour en haut
document.addEventListener('DOMContentLoaded', function() {
    // Créer le bouton retour en haut
    const scrollToTopBtn = document.createElement('button');
    scrollToTopBtn.innerHTML = '<i class="bi bi-arrow-up"></i>';
    scrollToTopBtn.className = 'btn btn-primary scroll-to-top';
    scrollToTopBtn.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
        display: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    `;
    
    document.body.appendChild(scrollToTopBtn);
    
    // Afficher/masquer le bouton selon le scroll
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            scrollToTopBtn.style.display = 'block';
        } else {
            scrollToTopBtn.style.display = 'none';
        }
    });
    
    // Fonctionnalité du bouton
    scrollToTopBtn.addEventListener('click', scrollToTop);
});

// Gestion des erreurs globales
window.addEventListener('error', function(e) {
    console.error('Erreur JavaScript:', e.error);
    showNotification('Une erreur est survenue. Veuillez réessayer.', 'error');
});

// Fonction pour vérifier la connexion internet
function checkOnlineStatus() {
    if (!navigator.onLine) {
        showNotification('Vous êtes hors ligne. Certaines fonctionnalités peuvent être limitées.', 'warning');
    }
}

window.addEventListener('online', () => {
    showNotification('Connexion internet rétablie.', 'success');
});

window.addEventListener('offline', () => {
    showNotification('Connexion internet perdue.', 'warning');
});

// Vérification initiale
checkOnlineStatus();