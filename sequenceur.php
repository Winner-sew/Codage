<?php
require 'includes/db.php';
include 'includes/header.php';
include 'includes/functions.php';
?>

<div class="container">

<script>
document.addEventListener("DOMContentLoaded", function() {
    let loaded = localStorage.getItem("loadedSequence");
    if (loaded) {
        document.getElementById("sequenceInput").value = loaded;
        localStorage.removeItem("loadedSequence");
    }
});
</script>
<?php

if (!isset($_SESSION['sequence'])) {
    $_SESSION['sequence'] = "";
}

if (!isset($_SESSION['history'])) {
    $_SESSION['history'] = [];
}

$message = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (isset($_POST["reset"])) {
        $_SESSION['sequence'] = "";
        $_SESSION['history'] = [];
        $message = "Séquence réinitialisée.";
    }

    elseif (!empty($_POST["sequence"])) {

        $inputSequence = strtoupper(trim($_POST["sequence"]));

        if (!isValidDNA($inputSequence)) {
            $error = "Séquence invalide. Utilisez uniquement A, T, G, C.";
        } else {

            $_SESSION['sequence'] = $inputSequence;

            // 🔬 SYNTHÈSE
            if (isset($_POST["synthese"])) {

                if (strpos($_SESSION['sequence'], 'U') !== false) {
                    $error = "Impossible : la synthèse complémentaire fonctionne uniquement sur l'ADN.";
                } else {

                    $newSequence = synthesizeComplement($_SESSION['sequence']);
                    $_SESSION['history'][] = $newSequence;
                    $_SESSION['sequence'] = $newSequence;
                    $message = "⚗️ Synthèse complémentaire effectuée.";

                    $type = "ADN";
                    $stmt = $pdo->prepare("INSERT INTO sequences (user_id, sequence, type) VALUES (?, ?, ?)");
                    $stmt->execute([$_SESSION['user_id'], $_SESSION['sequence'], $type]);
                }
            }

            // 🧬 MUTATION
            if (isset($_POST["muter"])) {

                $newSequence = mutateDNA($_SESSION['sequence']);
                $_SESSION['history'][] = $newSequence;
                $_SESSION['sequence'] = $newSequence;
                $message = "Mutation effectuée avec succès.";

                $type = (strpos($_SESSION['sequence'], 'U') !== false) ? "ARN" : "ADN";
                $stmt = $pdo->prepare("INSERT INTO sequences (user_id, sequence, type) VALUES (?, ?, ?)");
                $stmt->execute([$_SESSION['user_id'], $_SESSION['sequence'], $type]);
            }

            // 📝 TRANSCRIPTION
            if (isset($_POST["transcription"])) {

                if (strpos($_SESSION['sequence'], 'U') !== false) {
                    $error = "Impossible de transcrire : la séquence est déjà de l'ARN.";
                } else {

                    $newSequence = transcribeDNA($_SESSION['sequence']);
                    $_SESSION['history'][] = $newSequence;
                    $_SESSION['sequence'] = $newSequence;
                    $message = "📝 Transcription ADN → ARN effectuée.";

                    $type = "ARN";
                    $stmt = $pdo->prepare("INSERT INTO sequences (user_id, sequence, type) VALUES (?, ?, ?)");
                    $stmt->execute([$_SESSION['user_id'], $_SESSION['sequence'], $type]);
                }
            }
        }
    }

    else {
        $error = "Veuillez entrer une séquence ADN.";
    }

    /* ===============================
   🧬 INSERTION DE GÈNE
=================================*/

if (isset($_POST["insert_atg"])) {

    $gene = "ATG";
    $position = floor(strlen($_SESSION['sequence']) / 2);

    $newSequence =
        substr($_SESSION['sequence'], 0, $position)
        . $gene .
        substr($_SESSION['sequence'], $position);

    $_SESSION['sequence'] = $newSequence;
    $_SESSION['history'][] = "Insertion ATG → " . $newSequence;

    $message = "🧬 Gène ATG inséré avec succès.";

    $type = "ADN";
    $stmt = $pdo->prepare(
        "INSERT INTO sequences (user_id, sequence, type)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_SESSION['user_id'],
        $_SESSION['sequence'],
        $type
    ]);
}


if (isset($_POST["insert_gfp"])) {

    // Gène fluorescence exemple
    $gene = "GFPATGCGT";

    $position = floor(strlen($_SESSION['sequence']) / 2);

    $newSequence =
        substr($_SESSION['sequence'], 0, $position)
        . $gene .
        substr($_SESSION['sequence'], $position);

    $_SESSION['sequence'] = $newSequence;
    $_SESSION['history'][] = "Insertion GFP → " . $newSequence;

    $message = "✨ Gène fluorescent inséré.";

    $type = "ADN";
    $stmt = $pdo->prepare(
        "INSERT INTO sequences (user_id, sequence, type)
         VALUES (?, ?, ?)"
    );
    $stmt->execute([
        $_SESSION['user_id'],
        $_SESSION['sequence'],
        $type
    ]);
}
}
?>

<h2>🧬 Séquenceur ADN</h2>

<form method="POST">

    <input type="text"
       id="sequenceInput"
       name="sequence"
       placeholder="Entrez votre séquence ADN"
       value="<?php echo htmlspecialchars($_SESSION['sequence']); ?>">
    <button type="submit" name="muter">Muter</button>
    <button type="submit" name="reset">Réinitialiser</button>
    <button type="submit" name="synthese">Synthèse complémentaire</button>
    <button type="submit" name="transcription">📝 Transcription</button>

    <hr>

<h3>🧬 Insertion de gène rapide</h3>

<button type="submit" name="insert_atg">Insérer gène ATG</button>
<button type="submit" name="insert_gfp">Insérer gène GFP</button>
</form>

<?php if (!empty($error)) : ?>
    <p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<?php if (!empty($message)) : ?>
    <p class="message"><?php echo $message; ?></p>
<?php endif; ?>

<?php if (!empty($_SESSION['sequence']) && empty($error)) : ?>
    <div class="sequence-box">
        <?php
        $sequenceArray = str_split($_SESSION['sequence']);
        foreach ($sequenceArray as $base) {
            echo '<span class="base ' . $base . '">' . $base . '</span>';
        }
        ?>
    </div>
<?php endif; ?>

<h3>Historique des mutations :</h3>

<ul>
<?php foreach ($_SESSION['history'] as $item) : ?>
    <li><?php echo htmlspecialchars($item); ?></li>
<?php endforeach; ?>
</ul>

</div>

<?php include 'includes/footer.php'; ?>