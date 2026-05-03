<?php
// accueil.php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit;
}
$nom = $_SESSION['user_nom'] ?? 'Utilisateur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Université Révérend Kim</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      color: #fff;
      height: 100vh;
      background: url('imageuniversite.jpg') no-repeat center center fixed;
      background-size: cover;
      position: relative;
    }
    .overlay {
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.5);
    }
    header {
      position: relative;
      z-index: 2;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
    }
    .logo {
      font-size: 1.4rem;
      font-weight: bold;
    }
    .user-info {
      font-size: 0.9rem;
    }
    .top-actions {
      position: absolute;
      top: 15px;
      right: 30px;
      display: flex;
      gap: 10px;
      z-index: 3;
    }
    .btn {
      padding: 8px 14px;
      border-radius: 20px;
      border: none;
      cursor: pointer;
      font-size: 0.9rem;
      display: inline-flex;
      align-items: center;
      gap: 5px;
      background: rgba(255,255,255,0.15);
      color: #fff;
      backdrop-filter: blur(4px);
    }
    .btn:hover {
      background: rgba(255,255,255,0.3);
    }
    main {
      position: relative;
      z-index: 2;
      height: calc(100vh - 60px);
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 20px;
    }
    h1 {
      font-size: 2.4rem;
      margin-bottom: 10px;
    }
    p.subtitle {
      font-size: 1.1rem;
      margin-bottom: 20px;
    }
    .cards {
      display: flex;
      gap: 20px;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 20px;
    }
    .card {
      background: rgba(0,0,0,0.5);
      padding: 20px;
      border-radius: 12px;
      width: 260px;
      box-shadow: 0 0 10px rgba(0,0,0,0.4);
    }
    .card h3 {
      margin-top: 0;
    }
    footer {
      position: absolute;
      bottom: 10px;
      left: 0;
      right: 0;
      text-align: center;
      font-size: 0.8rem;
      z-index: 2;
      color: #ddd;
    }
  </style>
</head>
<body>
  <div class="overlay"></div>

  <header>
    <div class="logo">🎓 Université Révérend Kim</div>
    <div class="user-info">Connecté en tant que : <?= htmlspecialchars($nom) ?></div>
  </header>

  <div class="top-actions">
    <form action="etudiant_ajout.php" method="get">
      <button class="btn">👤 Ajouter un étudiant</button>
    </form>
    <form action="etudiants_listing.php" method="get">
      <button class="btn">📋 Listing</button>
    </form>
    <form action="lagout.php" method="post">
      <button class="btn">🚪 Déconnexion</button>
    </form>
  </div>

  <main>
    <div>
      <h1>Portail de gestion des étudiants</h1>
      <p class="subtitle">
        Enregistrez, consultez, modifiez et analysez les étudiants par faculté et promotion.
      </p>
      <div class="cards">
        <div class="card">
          <h3>👤 Nouvel étudiant</h3>
          <p>Enregistrez un nouvel étudiant avec toutes ses informations académiques.</p>
        </div>
        <div class="card">
          <h3>📋 Listing</h3>
          <p>Consultez, recherchez, modifiez ou supprimez les étudiants existants.</p>
        </div>
        <div class="card">
          <h3>📊 Tableau de bord</h3>
          <p>Visualisez le nombre d’étudiants par faculté.</p>
        </div>
      </div>
    </div>
  </main>

  <footer>
    &copy; <?= date('Y') ?> Université Révérend Kim - Système de gestion des étudiants
  </footer>
</body>
</html>

<?php
