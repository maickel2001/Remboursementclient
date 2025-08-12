<?php
require_once '../config/functions.php';
checkClient();

// Vérification des données
if (!isset($_POST['total']) || !isset($_POST['effectue']) || !isset($_POST['reste'])) {
    header('Location: calculateur.php');
    exit();
}

$total = (float)$_POST['total'];
$effectue = (float)$_POST['effectue'];
$reste = (float)$_POST['reste'];
$date = date('d/m/Y H:i');

// Création du contenu HTML pour le PDF
$html = '
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Calcul de Remboursement - RemboursePRO</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; border-bottom: 2px solid #6366f1; padding-bottom: 20px; margin-bottom: 30px; }
        .logo { font-size: 24px; font-weight: bold; color: #6366f1; }
        .title { font-size: 20px; color: #333; margin: 10px 0; }
        .calculation { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; }
        .row { display: flex; justify-content: space-between; margin: 10px 0; }
        .label { font-weight: bold; color: #555; }
        .value { font-size: 18px; color: #333; }
        .total { font-size: 20px; font-weight: bold; color: #6366f1; }
        .footer { margin-top: 40px; text-align: center; color: #666; font-size: 12px; }
        .info { background: #e3f2fd; padding: 15px; border-radius: 8px; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">RemboursePRO</div>
        <div class="title">Calcul de Remboursement</div>
        <div style="color: #666;">Généré le ' . $date . '</div>
    </div>
    
    <div class="calculation">
        <div class="row">
            <span class="label">Montant Total à Rembourser :</span>
            <span class="value">' . number_format($total, 2, ',', ' ') . ' €</span>
        </div>
        <div class="row">
            <span class="label">Remboursement Effectué :</span>
            <span class="value">' . number_format($effectue, 2, ',', ' ') . ' €</span>
        </div>
        <div class="row">
            <span class="label">Reste à Rembourser :</span>
            <span class="total">' . number_format($reste, 2, ',', ' ') . ' €</span>
        </div>
    </div>
    
    <div class="info">
        <strong>Informations :</strong><br>
        • Ce document a été généré automatiquement par la plateforme RemboursePRO<br>
        • Les montants sont calculés avec précision<br>
        • Pour toute question, contactez notre support client
    </div>
    
    <div class="footer">
        RemboursePRO - Plateforme de gestion des remboursements<br>
        contact@remboursepro.com | +33 1 23 45 67 89
    </div>
</body>
</html>';

// Configuration des en-têtes pour le téléchargement
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="calcul_remboursement_' . date('Y-m-d_H-i') . '.pdf"');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

// Utilisation de wkhtmltopdf si disponible, sinon affichage HTML
if (function_exists('shell_exec') && shell_exec('which wkhtmltopdf')) {
    // Création d'un fichier temporaire HTML
    $temp_html = tempnam(sys_get_temp_dir(), 'remboursepro_') . '.html';
    file_put_contents($temp_html, $html);
    
    // Conversion en PDF
    $temp_pdf = tempnam(sys_get_temp_dir(), 'remboursepro_') . '.pdf';
    $command = "wkhtmltopdf --encoding utf-8 --page-size A4 --margin-top 20 --margin-bottom 20 --margin-left 20 --margin-right 20 '$temp_html' '$temp_pdf'";
    shell_exec($command);
    
    if (file_exists($temp_pdf)) {
        readfile($temp_pdf);
        unlink($temp_html);
        unlink($temp_pdf);
    } else {
        // Fallback vers HTML
        echo $html;
    }
} else {
    // Fallback : affichage HTML (peut être imprimé en PDF via le navigateur)
    echo $html;
}
?>