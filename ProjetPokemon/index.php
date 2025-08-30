<?php
session_start();

if (isset($_POST['add_to_cart'])) {
    $item = [
        'id' => $_POST['id'],
        'nom' => $_POST['nom'],
        'prix' => $_POST['prix'],
        'image' => $_POST['image'],
        'quantite' => 1
    ];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$cartItem) {
        if ($cartItem['id'] == $item['id']) {
            $cartItem['quantite']++;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
}

// Gestion des quantités
if (isset($_POST['increase'])) {
    $index = $_POST['increase'];
    $_SESSION['cart'][$index]['quantite']++;
}

if (isset($_POST['decrease'])) {
    $index = $_POST['decrease'];
    if ($_SESSION['cart'][$index]['quantite'] > 1) {
        $_SESSION['cart'][$index]['quantite']--;
    } else {
        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
}

if (isset($_POST['remove'])) {
    $index = $_POST['remove'];
    unset($_SESSION['cart'][$index]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

if (isset($_POST['clear_cart'])) {
    $_SESSION['cart'] = [];
}

// Passer la commande
// Passer la commande
if (isset($_POST['checkout'])) {
    if (!isset($_SESSION['user'])) {
        echo "<div class='alert alert-warning text-center'>Vous devez être connecté pour passer une commande.</div>";
    } elseif (empty($_SESSION['cart'])) {
        echo "<div class='alert alert-danger text-center'>Votre panier est vide.</div>";
    } else {
        try {
            $db = new PDO("pgsql:host=localhost;dbname=projet_pokemon;port=5432", "postgres", "prout");
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Calcul du total
            $total = 0;
            foreach ($_SESSION['cart'] as $item) {
                $total += $item['prix'] * $item['quantite'];
            }

            // Insérer la commande
            $stmt = $db->prepare("INSERT INTO commandes (user_id, total, date_commande) VALUES (:user_id, :total, NOW()) RETURNING id");
            $stmt->execute([
                ':user_id' => $_SESSION['user_id'],
                ':total' => $total
            ]);
            $order_id = $stmt->fetchColumn();

            // Insérer les détails de commande et mettre à jour les stocks
            $stmtDetail = $db->prepare("INSERT INTO commande_details (commande_id, pokemon_id, quantite, prix) VALUES (:commande_id, :pokemon_id, :quantite, :prix)");
            $stmtUpdateStock = $db->prepare("UPDATE pokemon SET quantite = quantite - :quantite WHERE id = :id");

            foreach ($_SESSION['cart'] as $item) {
                // Insérer les détails
                $stmtDetail->execute([
                    ':commande_id' => $order_id,
                    ':pokemon_id' => $item['id'],
                    ':quantite' => $item['quantite'],
                    ':prix' => $item['prix']
                ]);

                // Mettre à jour le stock
                $stmtUpdateStock->execute([
                    ':quantite' => $item['quantite'],
                    ':id' => $item['id']
                ]);
            }

            // Vider le panier
            $_SESSION['cart'] = [];
            echo "<div class='alert alert-success text-center'>Commande passée avec succès ! Le stock a été mis à jour.</div>";
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger text-center'>Erreur : " . $e->getMessage() . "</div>";
        }
    }
}


// Page par défaut
if (!isset($_SESSION['page'])) {
    $_SESSION['page'] = 'accueil.php';
}

// Changement de page via GET
if (isset($_GET['page'])) {
    $_SESSION['page'] = $_GET['page'] . '.php';
}

$path = __DIR__ . '/content/' . $_SESSION['page'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Pokémon Shop (๑ > ᴗ < ๑)</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body { background: #ffe6f0; font-family: 'Comic Sans MS', cursive, sans-serif; }
        .navbar { background: linear-gradient(90deg, #ff99cc, #ff66b2); }
        .navbar-brand { font-size: 1.8rem; color: #fff !important; }
        .nav-link { color: #fff !important; }
        .nav-link:hover { text-shadow: 0 0 5px #fff; }
        .card { border-radius: 20px; box-shadow: 0 4px 10px rgba(255, 153, 204, 0.3); }
        .btn-success { background-color: #ff99cc; border: none; color: #fff; font-weight: bold; }
        .btn-success:hover { background-color: #ff66b2; }
        .btn-outline-primary { color: #ff66b2; border-color: #ff66b2; }
        .btn-outline-primary:hover { background-color: #ff66b2; color: #fff; }
        .badge { background-color: #ff66b2 !important; }
        h1,h2,h3,h4,h5 { color: #d63384; }
        .alert { border-radius: 15px; font-weight: bold; }
        table { background: #fff0f5; border-radius: 15px; }
        table th, table td { vertical-align: middle !important; }
    </style>
</head>
<body>

<header>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php?page=accueil">Pokémon Shop (๑ > ᴗ < ๑)</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php?page=accueil">Accueil</a></li>
                    <?php if (!isset($_SESSION['user'])): ?>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=login">Connexion</a></li>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=register">Inscription</a></li>
                    <?php else: ?>
                        <li class="nav-item"><span class="nav-link">Bienvenue, <?= htmlspecialchars($_SESSION['user']) ?></span></li>
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="index.php?page=panier">
                                🛒 Panier
                                <?php
                                $count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
                                if ($count > 0): ?>
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill"><?= $count ?></span>
                                <?php endif; ?>
                            </a>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="index.php?page=logout">Déconnexion</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main class="container my-4">
<?php
if (file_exists($path)) {
    include $path;
} else {
    include __DIR__ . '/content/page404.php';
}
?>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
