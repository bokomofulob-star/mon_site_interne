<?php
// etudiant_ajout.php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$facultes = [
    'Droit',
    'Médecine',
    'Informatique',
    'Économie',
    'Sciences de communication'
];

$promotions = ['L1','L2','L3','M1','M2'];

$errors = [];
$success = '';
$mode = 'ajout';
$id = $_GET['id'] ?? null;

$nom = $postnom = $prenom = $sexe = $faculte = $promotion = $filiere = $email = $adresse = $date_naissance = '';

if ($id) {
    $mode = 'modification';
    $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE id = ?");
    $stmt->execute([$id]);
    $et = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$et) {
        die("Étudiant introuvable.");
    }
    $nom = $et['nom'];
    $postnom = $et['postnom'];
    $prenom = $et['prenom'];
    $sexe = $et['sexe'];
    $faculte = $et['faculte'];
    $promotion = $et['promotion'];
    $filiere = $et['filiere'];
    $email = $et['email'];
    $adresse = $et['adresse'];
    $date_naissance = $et['date_naissance'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $postnom = trim($_POST['postnom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $sexe = $_POST['sexe'] ?? '';
    $faculte = $_POST['faculte'] ?? '';
    $promotion = $_POST['promotion'] ?? '';
    $filiere = trim($_POST['filiere'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $adresse = trim($_POST['adresse'] ?? '');
    $date_naissance = $_POST['date_naissance'] ?? '';

    if ($nom === '') $errors[] = "Le nom est obligatoire.";
    if ($postnom === '') $errors[] = "Le post-nom est obligatoire.";
    if ($prenom === '') $errors[] = "Le prénom est obligatoire.";
    if (!in_array($sexe, ['M','F'])) $errors[] = "Le sexe est obligatoire.";
    if (!in_array($faculte, $facultes)) $errors[] = "Faculté invalide.";
    if (!in_array($promotion, $promotions)) $errors[] = "Promotion invalide.";
    if ($filiere === '') $errors[] = "La filière est obligatoire.";
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
    if ($date_naissance === '') $errors[] = "La date de naissance est obligatoire.";

    if (empty($errors)) {
        if ($mode === 'ajout') {
            $stmt = $pdo->prepare("INSERT INTO etudiants (nom, postnom, prenom, sexe, faculte, promotion, filiere, email, adresse, date_naissance) VALUES (?,?,?,?,?,?,?,?,?,?)");
            $stmt->execute([$nom, $postnom, $prenom, $sexe, $faculte, $promotion, $filiere, $email, $adresse, $date_naissance]);
            $success = "Étudiant " . htmlspecialchars($nom . ' ' . $postnom) . " a été enregistré avec succès ✅";
        } else {
            $stmt = $pdo->prepare("UPDATE etudiants SET nom=?, postnom=?, prenom=?, sexe=?, faculte=?, promotion=?, filiere=?, email=?, adresse=?, date_naissance=? WHERE id=?");
            $stmt->execute([$nom, $postnom, $prenom, $sexe, $faculte, $promotion, $filiere, $email, $adresse, $date_naissance, $id]);
            $success = "Étudiant " . htmlspecialchars($nom . ' ' . $postnom) . " a été modifié avec succès ✅";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title><?= $mode === 'ajout' ? 'Ajouter un étudiant' : 'Modifier un étudiant' ?></title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f5f5;
      margin: 0;
      padding: 0;
    }
    header {
      background: #1e3c72;
      color: #fff;
      padding: 15px 25px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .title {
      font-size: 1.2rem;
      font-weight: bold;
    }
    .actions-header a {
      color: #fff;
      text-decoration: none;
      margin-left: 10px;
      font-size: 0.9rem;
    }
    main {
      padding: 20px;
      max-width: 900px;
      margin: 0 auto;
    }
    h2 {
      margin-top: 0;
    }
    .messages {
      margin-bottom: 15px;
    }
    .error-box {
      background: #ffebee;
      color: #c62828;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
    }
    .success-box {
      background: #e8f5e9;
      color: #2e7d32;
      padding: 10px;
      border-radius: 6px;
      margin-bottom: 10px;
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }
    .row {
      display: flex;
      gap: 15px;
      margin-bottom: 10px;
      flex-wrap: wrap;
    }
    .field {
      flex: 1;
      min-width: 200px;
    }
    label {
      display: block;
      font-weight: bold;
      margin-bottom: 4px;
    }
    input[type="text"],
    input[type="email"],
    input[type="date"],
    select,
    textarea {
      width: 100%;
      padding: 7px;
      border-radius: 6px;
      border: 1px solid #ccc;
      box-sizing: border-box;
    }
    textarea {
      resize: vertical;
      min-height: 60px;
    }
    .btns {
      margin-top: 15px;
      display: flex;
      gap: 10px;
    }
    .btn {
      padding: 8px 16px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-weight: bold;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .btn-save {
      background: #00c853;
      color: #fff;
    }
    .btn-save:hover {
      background: #00e676;
    }
    .btn-back {
      background: #ccc;
    }
    .btn-back:hover {
      background: #b0bec5;
    }
  </style>
  <script>
    const filieresParFaculte = {
      "Droit": [
        "Droit privé",
        "Droit public",
        "Droit économique",
        "Criminologie"
      ],
      "Médecine": [
        "Médecine générale"
      ],
      "Informatique": [
        "Administration réseaux et systèmes",
        "Génie logiciel",
        "Data science",
        "Cyber sécurité"
      ],
      "Économie": [
        "Finance",
        "Banque et assurance",
        "Économie monétaire",
        "Autre filière économie"
      ],
      "Sciences de communication": [
        "Communication des organisations",
        "Journalisme et médias",
        "Autre filière communication"
      ]
    };

    function majFilieres() {
      const faculteSelect = document.getElementById('faculte');
      const filiereSelect = document.getElementById('filiere');
      const fac = faculteSelect.value;

      filiereSelect.innerHTML = '<option value="">-- Choisir la filière --</option>';

      if (filieresParFaculte[fac]) {
        filieresParFaculte[fac].forEach(f => {
          const opt = document.createElement('option');
          opt.value = f;
          opt.textContent = f;
          filiereSelect.appendChild(opt);
        });
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      const faculteSelect = document.getElementById('faculte');
      faculteSelect.addEventListener('change', majFilieres);

      const faculteInitiale = "<?= htmlspecialchars($faculte) ?>";
      const filiereInitiale = "<?= htmlspecialchars($filiere) ?>";
      if (faculteInitiale) {
        faculteSelect.value = faculteInitiale;
        majFilieres();
        if (filiereInitiale) {
          const filiereSelect = document.getElementById('filiere');
          for (let i = 0; i < filiereSelect.options.length; i++) {
            if (filiereSelect.options[i].value === filiereInitiale) {
              filiereSelect.selectedIndex = i;
              break;
            }
          }
        }
      }
    });
  </script>
</head>
<body>
  <header>
    <div class="title">
      <?= $mode === 'ajout' ? '➕ Ajouter un nouvel étudiant' : '✏️ Modifier l’étudiant ' . htmlspecialchars($nom . ' ' . $postnom) ?>
    </div>
    <div class="actions-header">
      <a href="accueil.php">🏠 Accueil</a>
      <a href="etudiants_listing.php">📋 Listing</a>
    </div>
  </header>

  <main>
    <div class="messages">
      <?php if (!empty($errors)): ?>
        <div class="error-box">
          <?php foreach ($errors as $e): ?>
            <div>❌ <?= htmlspecialchars($e) ?></div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($success): ?>
        <div class="success-box">
          <?= $success ?>
        </div>
      <?php endif; ?>
    </div>

    <form method="post" action="">
      <div class="row">
        <div class="field">
          <label>Nom</label>
          <input type="text" name="nom" value="<?= htmlspecialchars($nom) ?>" required>
        </div>
        <div class="field">
          <label>Post-nom</label>
          <input type="text" name="postnom" value="<?= htmlspecialchars($postnom) ?>" required>
        </div>
        <div class="field">
          <label>Prénom</label>
          <input type="text" name="prenom" value="<?= htmlspecialchars($prenom) ?>" required>
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label>Sexe</label>
          <select name="sexe" required>
            <option value="">-- Choisir --</option>
            <option value="M" <?= $sexe === 'M' ? 'selected' : '' ?>>Masculin</option>
            <option value="F" <?= $sexe === 'F' ? 'selected' : '' ?>>Féminin</option>
          </select>
        </div>
        <div class="field">
          <label>Faculté</label>
          <select name="faculte" id="faculte" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($facultes as $f): ?>
              <option value="<?= $f ?>" <?= $faculte === $f ? 'selected' : '' ?>><?= $f ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="field">
          <label>Promotion</label>
          <select name="promotion" required>
            <option value="">-- Choisir --</option>
            <?php foreach ($promotions as $p): ?>
              <option value="<?= $p ?>" <?= $promotion === $p ? 'selected' : '' ?>><?= $p ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label>Filière</label>
          <select name="filiere" id="filiere" required>
            <option value="">-- Choisir la filière --</option>
          </select>
        </div>
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
        </div>
      </div>

      <div class="row">
        <div class="field">
          <label>Adresse</label>
          <textarea name="adresse"><?= htmlspecialchars($adresse) ?></textarea>
        </div>
        <div class="field">
          <label>Date de naissance</label>
          <input type="date" name="date_naissance" value="<?= htmlspecialchars($date_naissance) ?>" required>
        </div>
      </div>

      <div class="btns">
        <button type="submit" class="btn btn-save">💾 Enregistrer</button>
        <a href="accueil.php" class="btn btn-back">⬅️ Retour</a>
      </div>
    </form>
  </main>
</body>
</html>

<?php


