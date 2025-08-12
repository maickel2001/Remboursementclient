# RemboursePRO - Plateforme de Gestion des Remboursements

RemboursePRO est une plateforme professionnelle de gestion des remboursements offrant un service sécurisé, rapide et transparent pour les clients, avec un tableau de bord d'administration complet.

## 🚀 Fonctionnalités

### 👥 Clients
- **Inscription et Connexion** : Système d'authentification sécurisé
- **Dashboard Personnel** : Vue d'ensemble des remboursements et statistiques
- **Nouveau Remboursement** : Formulaire complet avec champs conditionnels
- **Calculateur Intégré** : Simulation de remboursements en temps réel
- **Historique** : Suivi de tous les remboursements effectués
- **Profil** : Gestion des informations personnelles et photo de profil

### 🔐 Administrateurs
- **Dashboard Admin** : Statistiques globales et graphiques
- **Gestion des Remboursements** : Validation, refus, réinitialisation
- **Gestion des Utilisateurs** : Promotion/rétrogradation des rôles
- **Paramètres du Site** : Configuration des informations générales

## 🛠️ Technologies Utilisées

- **Backend** : PHP 8.0+ (approche native, sans framework lourd)
- **Base de Données** : MySQL (compatible Hostinger)
- **Frontend** : HTML5, CSS3, JavaScript
- **Framework CSS** : Bootstrap 5.3.3
- **Animations** : AOS (Animate On Scroll)
- **Graphiques** : Chart.js
- **Icônes** : Bootstrap Icons

## 📋 Prérequis

- PHP 8.0 ou supérieur
- MySQL 5.7 ou supérieur
- Serveur web (Apache/Nginx)
- Extension PHP PDO MySQL
- Extension PHP mail (pour l'envoi d'emails)

## 🚀 Installation

### 1. Cloner le Projet
```bash
git clone [URL_DU_REPO]
cd remboursepro
```

### 2. Configuration de la Base de Données

#### Option A : Via phpMyAdmin (Hostinger)
1. Connectez-vous à votre panneau Hostinger
2. Ouvrez phpMyAdmin
3. Créez une nouvelle base de données : `remboursepro_db`
4. Importez le fichier `database/schema.sql`

#### Option B : Via Ligne de Commande
```bash
mysql -u votre_utilisateur -p
CREATE DATABASE remboursepro_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE remboursepro_db;
SOURCE database/schema.sql;
```

### 3. Configuration de la Connexion
Éditez le fichier `config/database.php` :
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'remboursepro_db');
define('DB_USER', 'votre_utilisateur_mysql');
define('DB_PASS', 'votre_mot_de_passe_mysql');
```

### 4. Configuration des Emails
Le système utilise la fonction `mail()` de PHP. Assurez-vous que votre serveur est configuré pour l'envoi d'emails.

### 5. Permissions des Dossiers
```bash
chmod 755 assets/images/
chmod 644 config/*.php
```

## 🔧 Configuration

### Compte Administrateur par Défaut
- **Email** : admin@remboursepro.com
- **Mot de passe** : password
- **Rôle** : admin

⚠️ **Important** : Changez ce mot de passe après la première connexion !

### Personnalisation
- Modifiez les couleurs dans `assets/css/style.css` (variables CSS)
- Ajustez les paramètres du site via le dashboard admin
- Personnalisez les emails dans les fichiers PHP

## 📱 Utilisation

### Accès Client
1. Accédez à la page d'accueil
2. Cliquez sur "Inscription" pour créer un compte
3. Connectez-vous et accédez à votre dashboard
4. Effectuez des demandes de remboursement

### Accès Administrateur
1. Connectez-vous avec le compte admin
2. Accédez au dashboard administrateur
3. Gérez les remboursements et utilisateurs

## 🔒 Sécurité

- **Hachage des mots de passe** : Utilisation de `password_hash()`
- **Protection CSRF** : Tokens de sécurité sur tous les formulaires
- **Validation des entrées** : Sanitisation côté serveur et client
- **Prévention XSS** : Utilisation de `htmlspecialchars()`
- **Contrôle d'accès** : Vérification des rôles et permissions

## 📊 Structure de la Base de Données

### Table `users`
- Informations des utilisateurs (clients et administrateurs)
- Rôles et permissions
- Photos de profil

### Table `remboursements`
- Détails des demandes de remboursement
- Statuts et suivi
- Moyens de paiement

### Table `settings`
- Paramètres globaux du site
- Configuration des emails

## 🎨 Personnalisation du Design

### Couleurs Principales
```css
:root {
    --primary-color: #6366f1;    /* Bleu principal */
    --secondary-color: #f59e0b;  /* Orange */
    --success-color: #10b981;    /* Vert */
    --danger-color: #ef4444;     /* Rouge */
}
```

### Modifier le Style
1. Éditez `assets/css/style.css`
2. Ajustez les variables CSS
3. Personnalisez les composants Bootstrap

## 📧 Configuration des Emails

Le système envoie automatiquement des emails pour :
- Confirmation d'inscription
- Confirmation de demande de remboursement
- Mise à jour du statut des remboursements

### Test des Emails
```php
// Dans config/functions.php
function sendEmail($to, $subject, $message) {
    // Ajoutez ici votre logique d'envoi personnalisée
    // Exemple avec PHPMailer ou autre service
}
```

## 🚀 Déploiement sur Hostinger

1. **Upload des Fichiers**
   - Compressez le projet en ZIP
   - Uploadez via le gestionnaire de fichiers Hostinger

2. **Base de Données**
   - Créez la base via phpMyAdmin
   - Importez le schéma SQL

3. **Configuration**
   - Modifiez `config/database.php` avec vos identifiants
   - Testez la connexion

4. **Vérification de l'Installation**
   - Accédez à `install_check.php` pour diagnostiquer automatiquement les problèmes
   - Vérifiez les extensions PHP, fichiers, permissions et base de données
   - **⚠️ Important** : Supprimez `install_check.php` après vérification

5. **Test**
   - Accédez à votre site
   - Testez l'inscription et la connexion
   - Vérifiez l'envoi d'emails

## 🔧 Maintenance

### Sauvegarde
- Sauvegardez régulièrement la base de données
- Conservez une copie des fichiers de configuration

### Mises à Jour
- Surveillez les mises à jour de sécurité PHP
- Maintenez les dépendances à jour

### Logs
- Surveillez les erreurs PHP
- Vérifiez les tentatives de connexion échouées

## 🐛 Dépannage

### Problèmes Courants

#### Erreur de Connexion à la Base
- Vérifiez les identifiants dans `config/database.php`
- Assurez-vous que la base existe
- Vérifiez les permissions utilisateur

#### Emails non Envoyés
- Vérifiez la configuration SMTP du serveur
- Testez la fonction `mail()` de PHP
- Consultez les logs du serveur

#### Problèmes d'Upload
- Vérifiez les permissions des dossiers
- Ajustez la limite de taille des fichiers PHP

## 📞 Support

Pour toute question ou problème :
- Consultez la documentation
- Vérifiez les logs d'erreur
- Contactez l'équipe de développement

## 📄 Licence

Ce projet est développé pour un usage commercial. Tous droits réservés.

---

**RemboursePRO** - Votre partenaire de confiance pour la gestion des remboursements.