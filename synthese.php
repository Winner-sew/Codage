<?php
include 'includes/header.php';
include 'includes/functions.php';

$sequence = "";
$error = "";
$showProgress = false;

$length = 0;
$gcRate = 0;
$successRate = 0;
$result = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST["sequence"])) {

        $sequence = strtoupper(trim($_POST["sequence"]));

        if (!isValidDNA($sequence)) {
            $error = "Séquence invalide. Utilisez uniquement A, T, G, C.";
        } else {

            $length = strlen($sequence);

            $gcCount =
                substr_count($sequence,'G') +
                substr_count($sequence,'C');

            $gcRate = ($gcCount / $length) * 100;

            if ($gcRate < 40) {
                $successRate = 20;
            } elseif ($gcRate <= 60) {
                $successRate = 70;
            } else {
                $successRate = 95;
            }

            $result =
                (rand(1,100) <= $successRate)
                ? "Succès"
                : "Échec";

            $showProgress = true;
        }

    } else {
        $error = "Veuillez entrer une séquence ADN.";
    }
}
?>

<div class="container">

<h2>⚗️ Machine de Synthèse ADN</h2>

<form method="POST">

<input type="text"
name="sequence"
placeholder="Entrez une séquence ADN"
value="<?php echo htmlspecialchars($sequence); ?>">

<button type="submit">
Lancer la synthèse
</button>

</form>

<?php if($error): ?>
<p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<?php if($showProgress): ?>

<div class="progress">
<div id="progressBar" class="progress-bar">0%</div>
</div>

<!-- données serveur -->
<div id="serverResult"
data-result="<?php echo $result;?>"
data-gc="<?php echo round($gcRate,2);?>"
data-rate="<?php echo $successRate;?>">
</div>

<div id="resultContainer" style="display:none">

<div class="report <?php echo strtolower($result); ?>">

<h3>📊 Rapport de Synthèse</h3>

<div class="report-grid">

<div class="report-item">
<span>🧬 Longueur</span>
<strong><?php echo $length;?> bases</strong>
</div>

<div class="report-item">
<span>🧪 Taux GC</span>
<strong><?php echo round($gcRate,2);?>%</strong>
</div>

<div class="report-item">
<span>🎯 Probabilité</span>
<strong><?php echo $successRate;?>%</strong>
</div>

<div class="report-item result">
<span>⚙️ Résultat</span>
<strong><?php echo $result;?></strong>
</div>

</div>
</div>

<div id="syntheseResult"></div>
<p id="syntheseMessage"></p>

</div>

<?php endif; ?>

</div>

<?php include 'includes/footer.php'; ?>