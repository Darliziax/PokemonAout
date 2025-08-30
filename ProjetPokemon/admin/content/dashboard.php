<?php
require_once __DIR__ . "/../src/php/db/db_pg_connect.php";

// Sécurité : accès admin uniquement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit();
}

// Récupérer tous les Pokémon
$stmt = $db->query("SELECT * FROM pokemon ORDER BY id DESC");
$pokemons = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Pokémon ✨</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background: #ffe6f0; }
        .navbar { background: #ff99cc !important; }
        .navbar-brand, .nav-link { color: #fff !important; font-weight: bold; }
        .card { border-radius: 15px; background: #fff0f6; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .btn-primary { background: #ff66b2; border: none; border-radius: 12px; }
        .btn-danger { background: #ff3399; border: none; border-radius: 12px; }
        .btn-success { background: #ff99cc; border: none; border-radius: 12px; color: #fff; }
        .table th, .table td { vertical-align: middle; }
        .alert-success { background-color: #ffccf2; color: #b30059; border: none; border-radius: 12px; }
        img { border-radius: 10px; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg mb-4">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php?page=dashboard">Admin Dashboard ✨</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php?page=dashboard">Accueil</a></li>
        <li class="nav-item"><a class="nav-link" href="index.php?page=add">➕ Ajouter un Pokémon</a></li>
        <li class="nav-item"><a class="nav-link" href="../index.php?page=logout">Déconnexion</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
    <h1 class="mb-4 text-center" style="color:#d63384;">Gestion des Pokémon 💖</h1>

    <!-- Message d'alerte si nécessaire -->
    <?php if (!empty($_GET['msg'])): ?>
        <div class="alert alert-success text-center"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <div class="text-center mb-3">
        <a href="index.php?page=add" class="btn btn-success">➕ Ajouter un Pokémon</a>
    </div>

    <table class="table table-striped table-bordered table-hover align-middle">
        <thead class="table-dark" style="background:#ff66b2; color:#fff;">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Quantité</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pokemons as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['id']) ?></td>
                    <td><?= htmlspecialchars($p['nom']) ?></td>
                    <td style="color:#ff66b2; font-weight:bold;"><?= htmlspecialchars($p['prix']) ?> €</td>
                    <td><?= intval($p['quantite']) ?></td>
                    <td>
                        <?php if ($p['image']): ?>
                            <img src="assets/images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['nom']) ?>" width="50">
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="index.php?page=edit&id=<?= $p['id'] ?>" class="btn btn-sm btn-primary mb-1">✏ Modifier</a>
                        <a href="index.php?page=delete&id=<?= $p['id'] ?>" class="btn btn-sm btn-danger mb-1" onclick="return confirm('Supprimer ce Pokémon ?')">🗑 Supprimer</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
