<?php
session_start();

// Fonctions de sécurité et utilitaires
function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ../login.php');
        exit();
    }
}

function checkAdmin() {
    checkLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ../client/dashboard.php');
        exit();
    }
}

function checkClient() {
    checkLogin();
    if ($_SESSION['role'] !== 'client') {
        header('Location: ../admin/dashboard.php');
        exit();
    }
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

function sendEmail($to, $subject, $message) {
    $headers = "From: noreply@remboursepro.com\r\n";
    $headers .= "Reply-To: noreply@remboursepro.com\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($to, $subject, $message, $headers);
}

function formatMoney($amount) {
    return number_format($amount, 2, ',', ' ') . ' €';
}

function getStatusBadge($status) {
    $badges = [
        'en_attente' => '<span class="badge bg-warning">En attente</span>',
        'valide' => '<span class="badge bg-success">Validé</span>',
        'refuse' => '<span class="badge bg-danger">Refusé</span>'
    ];
    return $badges[$status] ?? '<span class="badge bg-secondary">Inconnu</span>';
}
?>