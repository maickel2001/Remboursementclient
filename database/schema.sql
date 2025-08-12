-- Schéma de base de données pour RemboursePRO
-- Compatible avec Hostinger et phpMyAdmin

-- Création de la base de données
CREATE DATABASE IF NOT EXISTS remboursepro_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE remboursepro_db;

-- Table des utilisateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    photo_profil VARCHAR(255) DEFAULT 'default.jpg',
    role ENUM('client', 'admin') DEFAULT 'client',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table des remboursements
CREATE TABLE IF NOT EXISTS remboursements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    montant_rembourser DECIMAL(10,2) NOT NULL,
    remboursement_effectue DECIMAL(10,2) NOT NULL,
    reste_rembourser DECIMAL(10,2) NOT NULL,
    moyen_paiement ENUM('carte_recharge', 'code_rechargement', 'carte_bancaire') NOT NULL,
    type_carte VARCHAR(50),
    numero_carte VARCHAR(255),
    statut ENUM('en_attente', 'valide', 'refuse') DEFAULT 'en_attente',
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Table des paramètres du site
CREATE TABLE IF NOT EXISTS settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_site VARCHAR(100) DEFAULT 'RemboursePRO',
    email_contact VARCHAR(255) DEFAULT 'contact@remboursepro.com',
    date_modification TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertion des données initiales
INSERT INTO users (nom, email, password, role) VALUES 
('Administrateur', 'admin@remboursepro.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

INSERT INTO settings (nom_site, email_contact) VALUES 
('RemboursePRO', 'contact@remboursepro.com');

-- Index pour optimiser les performances
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_remboursement_user ON remboursements(user_id);
CREATE INDEX idx_remboursement_statut ON remboursements(statut);
CREATE INDEX idx_remboursement_date ON remboursements(date_creation);