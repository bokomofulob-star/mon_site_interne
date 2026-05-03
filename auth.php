<?php
// auth.php
session_start();
require_once 'db.php';

$errors = [];
$success = '';
$nom = $email = '';

if (isset($_SESSION['user_id'])) {
    header('Location: accueil.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom   = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';

    if ($nom === '') {
        $errors[] = "Le nom est obligatoire.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Adresse email invalide.";
    }
    if (strlen($pass) < 4) {
        $errors[] = "Le mot de passe doit contenir au moins 4 caractères.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            if (hash('sha256', $pass) === $user['password_hash']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nom'] = $user['nom'];
                $_SESSION['user_email'] = $user['email'];
                header('Location: accueil.php');
                exit;
            } else {
                $errors[] = "Mot de passe incorrect.";
            }
        } else {
            $hash = hash('sha256', $pass);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$nom, $email, $hash]);
            $success = "Compte créé avec succès. Vous pouvez vous reconnecter avec vos identifiants.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Authentification - Université Révérend Kim</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
    }
    .auth-container {
      background: rgba(0,0,0,0.4);
      padding: 30px;
      border-radius: 12px;
      width: 380px;
      box-shadow: 0 0 15px rgba(0,0,0,0.5);
    }
    h1 {
      text-align: center;
      margin-bottom: 10px;
    }
    p.subtitle {
      text-align: center;
      font-size: 0.9rem;
      margin-bottom: 20px;
      color: #ddd;
    }
    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
      width: 100%;
      padding: 8px;
      border-radius: 6px;
      border: none;
      margin-top: 5px;
      box-sizing: border-box;
    }
    .btn {
      margin-top: 20px;
      width: 100%;
      padding: 10px;
      border-radius: 6px;
      border: none;
      background: #00c853;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
      font-size: 1rem;
    }
    .btn:hover {
      background: #00e676;
    }
    .links {
      margin-top: 15px;
      text-align: center;
      font-size: 0.85rem;
    }
    .links a {
      color: #ffeb3b;
      text-decoration: none;
      margin: 0 5px;
    }
    .errors {
      background: rgba(255,0,0,0.2);
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
    }
    .success {
      background: rgba(0,255,0,0.2);
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <h1>🔐 Connexion</h1>
    <p class="subtitle">Université Révérend Kim</p>

    <?php if (!empty($errors)): ?>
      <div class="errors">
        <?php foreach ($errors as $e): ?>
          <div>❌ <?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success">
        ✅ <?= htmlspecialchars($success) ?>
      </div>
    <?php endif; ?>

    <form method="post" action="auth.php">
      <label>Nom complet 👤</label>
      <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" required>

      <label>Adresse email 📧</label>
      <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

      <label>Mot de passe 🔑</label>
      <input type="password" name="password" required>

      <button type="submit" class="btn">Se connecter / Créer un compte</button>
    </form>

    <div class="links">
      <a href="#">Mot de passe oublié ?</a> |
      <a href="#">Adresse email oubliée ?</a>
    </div>
  </div>
</body>
</html>

<?php

