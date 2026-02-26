<?php
include 'includes/header.php';
include 'includes/functions.php';

if (!isset($_SESSION['sequence'])) {
    $_SESSION['sequence'] = "";
}

if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

$currentSequence = $_SESSION['sequence'];

$length = strlen($currentSequence);
$gcContent = calculateGCContent($currentSequence);

$stability = "N/A";

if ($gcContent >= 60) {
    $stability = "Très stable 🔥";
} elseif ($gcContent >= 40) {
    $stability = "Stable ⚖️";
} elseif ($gcContent > 0) {
    $stability = "Peu stable ⚠️";
}

$historyCount = count($_SESSION['history']);
$lastOperation = $historyCount > 0 ? end($_SESSION['history']) : "Aucune";

$type = "Aucune";

if (!empty($currentSequence)) {
    $type = (strpos($currentSequence, 'U') !== false) ? "ARN 🧪" : "ADN 🧬";
}
?>

<div class="container">

<h2>🧪 Tableau de Bord - LabGenius</h2>

<div class="dashboard">

    <div class="card">
        <h3>🧬 Séquence actuelle</h3>
        <p><?php echo !empty($currentSequence) ? $currentSequence : "Aucune"; ?></p>
    </div>

    <div class="card">
        <h3>🔬 Type</h3>
        <p><?php echo $type; ?></p>
    </div>

    <div class="card">
        <h3>📚 Expériences effectuées</h3>
        <p><?php echo $historyCount; ?></p>
    </div>

    <div class="card">
        <h3>⚗️ Dernier résultat</h3>
        <p><?php echo $lastOperation; ?></p>
    </div>

    <div class="card">
        <h3>📏 Longueur</h3>
        <p><?php echo $length; ?> bases</p>
    </div>

    <div class="card">
        <h3>🧪 % GC</h3>
        <p><?php echo $gcContent; ?>%</p>
    </div>

    <div class="card">
        <h3>⚛️ Stabilité</h3>
        <p><?php echo $stability; ?></p>
    </div>

</div>

</div>

<?php include 'includes/footer.php'; ?>