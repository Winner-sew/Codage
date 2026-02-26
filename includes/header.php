<?php
// Démarrer la session UNE SEULE fois
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>LabGenius</title>
    <link rel="stylesheet" href="/labgenius/assets/css/style.css">
</head>
<body>

<?php
// Vérifier si l'utilisateur est connecté
$isLoggedIn = isset($_SESSION['user']);
?>

<?php if ($isLoggedIn): ?>
    <!-- HEADER COMPLET avec logo et menu pour utilisateurs connectés -->
    <div class="logo-container">
        <h1>🧬 LabGenius</h1>
    </div>

    <nav class="navbar">
        <div class="nav-links">
            <a href="/labgenius/index.php">Dashboard</a>
            <a href="/labgenius/sequenceur.php">Séquenceur</a>
            <a href="/labgenius/synthese.php">Synthèse</a>
            <a href="/labgenius/bibliotheque.php">Bibliothèque</a>
        </div>
        <div>
            <a href="/labgenius/logout.php" class="logout">Déconnexion</a>
        </div>
    </nav>

<?php else: ?>
    <!-- HEADER SIMPLE pour pages publiques (login, register) -->
    <div class="logo-container" style="justify-content: center; padding: 20px;">
        <h1>🧬 LabGenius</h1>
    </div>
<?php endif; ?>

<main class="container"></main>