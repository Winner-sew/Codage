<?php
// PAS de session_start() ici (déjà dans header.php)
require 'includes/db.php';
include 'includes/header.php';

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Validation
    if (empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Tous les champs sont obligatoires.";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas.";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères.";
    } else {
        // Vérifier si l'utilisateur existe déjà
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        if ($stmt->fetch()) {
            $error = "Ce nom d'utilisateur est déjà pris.";
        } else {
            // Créer le compte
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            
            if ($stmt->execute([$username, $hashed_password])) {
                $success = "Compte créé avec succès ! <a href='login.php'>Connectez-vous</a>";
            } else {
                $error = "Erreur lors de la création du compte.";
            }
        }
    }
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>📝 Inscription</h2>

        <form method="POST">
            <input type="text" 
                   name="username" 
                   placeholder="Nom d'utilisateur" 
                   value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>"
                   required>

            <input type="password" 
                   name="password" 
                   placeholder="Mot de passe (min. 6 caractères)" 
                   required>

            <input type="password" 
                   name="confirm_password" 
                   placeholder="Confirmer le mot de passe" 
                   required>

            <button type="submit">Créer un compte</button>
        </form>

        <p>Déjà un compte ? <a href="login.php">Se connecter</a></p>

        <?php if ($error): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php endif; ?>

        <?php if ($success): ?>
            <p class="success"><?php echo $success; ?></p>
        <?php endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>