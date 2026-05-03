<?php	
// etudiants_listing.php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}

$faculte_filter = $_GET['faculte'] ?? '';
$promotion_filter = $_GET['promotion'] ?? '';
$search = trim($_GET['search'] ?? '');

$facultes = [
    'Droit',
    'Médecine',
    'Informatique',
    'Économie',
    'Sciences de communication'
];
$promotions = ['L1','L2','L3','M1','M2'];

$where = [];
$params = [];

if ($faculte_filter !== '' && in_array($faculte_filter, $facultes)) {
    $where[] = "faculte = ?";
    $params[] = $faculte_filter;
}
if ($promotion_filter !== '' && in_array($promotion_filter, $promotions)) {
    $where[] = "promotion = ?";
    $params[] = $promotion_filter;
}
if ($search !== '') {
    $where[] = "(nom LIKE ? OR postnom LIKE ? OR prenom LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql = "SELECT * FROM etudiants";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY faculte, promotion, nom";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dash = $pdo->query("SELECT faculte, COUNT(*) as total FROM etudiants GROUP BY faculte")->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && isset($_POST['selected_id'])) {
        $id = (int)$_POST['selected_id'];
        if ($id <= 0) {
            $errors[] = "Veuillez sélectionner un étudiant.";
        } else {
            if ($_POST['action'] === 'delete') {
                $stmt = $pdo->prepare("SELECT nom, postnom FROM etudiants WHERE id = ?");
                $stmt->execute([$id]);
                $et = $stmt->fetch(PDO::FETCH_ASSOC);
                if ($et) {
                    $stmt = $pdo->prepare("DELETE FROM etudiants WHERE id = ?");
                    $stmt->execute([$id]);
                    $success = "Étudiant " . htmlspecialchars($et['nom'] . ' ' . $et['postnom']) . " a été supprimé avec succès ✅";
                } else {
                    $errors[] = "Étudiant introuvable.";
                }
            } elseif ($_POST['action'] === 'edit') {
                header("Location: etudiant_ajout.php?id=" . $id);
                exit;
            }
        }
    } else {
        $errors[] = "Veuillez sélectionner un étudiant avant d’effectuer une action.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Listing des étudiants</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #fafafa;
      margin: 0;
    }
    header {
      background: #2a5298;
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
      max-width: 1100px;
      margin: 0 auto;
    }
    .filters, .dashboard {
      background: #fff;
      padding: 15px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
      margin-bottom: 15px;
    }
    .filters form {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      align-items: center;
    }
    .filters label {
      font-weight: bold;
      font-size: 0.9rem;
    }
    .filters select,
    .filters input[type="text"] {
      padding: 5px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    .filters button {
      padding: 6px 12px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      background: #00b0ff;
      color: #fff;
      font-size: 0.9rem;
    }
    .filters button:hover {
      background: #40c4ff;
    }
    .messages {
      margin-bottom: 10px;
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
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 8px rgba(0,0,0,0.05);
    }
    th, td {
      padding: 8px;
      border-bottom: 1px solid #eee;
      font-size: 0.9rem;
      text-align: left;
    }
    th {
      background: #f5f5f5;
    }
    tr:hover {
      background: #f1f8e9;
    }
    .actions-row {
      margin-top: 10px;
      display: flex;
      gap: 10px;
    }
    .btn {
      padding: 7px 14px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 5px;
    }
    .btn-edit {
      background: #ffb300;
      color: #fff;
    }
    .btn-edit:hover {
      background: #ffc107;
    }
    .btn-delete {
      background: #e53935;
      color: #fff;
    }
    .btn-delete:hover {
      background: #f44336;
    }
    .btn-back {
      background: #ccc;
    }
    .btn-back:hover {
      background: #b0bec5;
    }
    .dashboard-items {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }
    .dash-card {
      background: #e3f2fd;
      padding: 10px;
      border-radius: 8px;
      min-width: 150px;
      text-align: center;
      font-size: 0.9rem;
    }
  </style>
  <script>
    function confirmDelete() {
      return confirm("Voulez-vous vraiment supprimer cet étudiant ?");
    }
  </script>
</head>
<body>
  <header>
    <div class="title">📋 Listing des étudiants</div>
    <div class="actions-header">
      <a href="accueil.php">🏠 Accueil</a>
      <a href="etudiant_ajout.php">➕ Ajouter</a>
    </div>
  </header>

  <main>
    <div class="dashboard">
      <h3>📊 Tableau de bord - Étudiants par faculté</h3>
      <div class="dashboard-items">
        <?php if ($dash): ?>
          <?php foreach ($dash as $d): ?>
            <div class="dash-card">
              <div>🎓 <?= htmlspecialchars($d['faculte']) ?></div>
              <div><strong><?= (int)$d['total'] ?></strong> étudiant(s)</div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Aucun étudiant enregistré pour le moment.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="filters">
      <form method="get" action="">
        <label>Faculté :</label>
        <select name="faculte">
          <option value="">Toutes</option>
          <?php foreach ($facultes as $f): ?>
            <option value="<?= $f ?>" <?= $faculte_filter === $f ? 'selected' : '' ?>><?= $f ?></option>
          <?php endforeach; ?>
        </select>

        <label>Promotion :</label>
        <select name="promotion">
          <option value="">Toutes</option>
          <?php foreach ($promotions as $p): ?>
            <option value="<?= $p ?>" <?= $promotion_filter === $p ? 'selected' : '' ?>><?= $p ?></option>
          <?php endforeach; ?>
        </select>

        <label>Recherche (nom) :</label>
        <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Nom, post-nom, prénom">

        <button type="submit">🔍 Filtrer</button>
      </form>
    </div>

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

    <form method="post" action="" onsubmit="if (this.action.value === 'delete') return confirmDelete();">
      <table>
        <tr>
          <th></th>
          <th>Nom</th>
          <th>Post-nom</th>
          <th>Prénom</th>
          <th>Sexe</th>
          <th>Faculté</th>
          <th>Promotion</th>
          <th>Filière</th>
          <th>Email</th>
        </tr>
        <?php if ($etudiants): ?>
          <?php foreach ($etudiants as $et): ?>
            <tr>
              <td>
                <input type="radio" name="selected_id" value="<?= (int)$et['id'] ?>">
              </td>
              <td><?= htmlspecialchars($et['nom']) ?></td>
              <td><?= htmlspecialchars($et['postnom']) ?></td>
              <td><?= htmlspecialchars($et['prenom']) ?></td>
              <td><?= htmlspecialchars($et['sexe']) ?></td>
              <td><?= htmlspecialchars($et['faculte']) ?></td>
              <td><?= htmlspecialchars($et['promotion']) ?></td>
              <td><?= htmlspecialchars($et['filiere']) ?></td>
              <td><?= htmlspecialchars($et['email']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="9">Aucun étudiant trouvé.</td>
          </tr>
        <?php endif; ?>
      </table>

      <div class="actions-row">
        <button type="submit" name="action" value="edit" class="btn btn-edit">✏️ Modifier</button>
        <button type="submit" name="action" value="delete" class="btn btn-delete">🗑️ Supprimer</button>
        <a href="accueil.php" class="btn btn-back">⬅️ Retour</a>
      </div>
    </form>
  </main>
</body>
</html>


<?php
