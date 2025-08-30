<?php
require_once __DIR__ . "/../src/php/db/db_pg_connect.php";

// Sécurité : accès admin uniquement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php?page=dashboard");
    exit();
}

// Récupérer le Pokémon
$stmt = $db->prepare("SELECT * FROM pokemon WHERE id = :id");
$stmt->execute([':id' => $id]);
$pokemon = $stmt->fetch();

if (!$pokemon) {
    header("Location: index.php?page=dashboard");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom']);
    $prix = trim($_POST['prix']);
    $quantite = trim($_POST['quantite']);

    // Gestion de l'image
    $imagePath = $pokemon['image']; // conserver l'image existante
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = __DIR__ . "/../assets/images/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $filename = basename($_FILES['image']['name']);
        $imagePath = $filename;
        move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $filename);
    }

    if ($nom && $prix !== '' && $quantite !== '') {
        try {
            $stmt = $db->prepare("UPDATE pokemon SET nom = :nom, prix = :prix, quantite = :quantite, image = :image WHERE id = :id");
            $stmt->execute([
                ':nom' => $nom,
                ':prix' => $prix,
                ':quantite' => $quantite,
                ':image' => $imagePath,
                ':id' => $id
            ]);

            header("Location: index.php?page=dashboard&msg=Pokémon+modifié+avec+succès");
            exit();
        } catch (PDOException $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Pokémon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#ffe6f0;">

<div class="container mt-5">
    <h1 class="mb-4 text-center" style="color:#d63384;">Modifier le Pokémon ✨</h1>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data" class="p-4 bg-white rounded shadow-sm">
        <div class="mb-3">
            <label for="nom" class="form-label" style="color:#d63384;">Nom du Pokémon</label>
            <input type="text" name="nom" id="nom" class="form-control" value="<?= htmlspecialchars($pokemon['nom']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label" style="color:#d63384;">Prix (€)</label>
            <input type="number" step="0.01" name="prix" id="prix" class="form-control" value="<?= htmlspecialchars($pokemon['prix']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label" style="color:#d63384;">Quantité</label>
            <input type="number" name="quantite" id="quantite" class="form-control" value="<?= intval($pokemon['quantite']) ?>" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label" style="color:#d63384;">Image (optionnelle)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <?php if ($pokemon['image']): ?>
                <img id="preview" src="assets/images/<?= htmlspecialchars($pokemon['image']) ?>" style="max-width:150px; margin-top:10px; border-radius:12px;" />
            <?php else: ?>
                <img id="preview" style="max-width:150px; margin-top:10px; display:none; border-radius:12px;" />
            <?php endif; ?>
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-pink" style="border-radius:12px;">Enregistrer 💖</button>
            <a href="index.php?page=dashboard" class="btn btn-secondary" style="border-radius:12px;">Annuler</a>
        </div>
    </form>
</div>

<script>
    // Aperçu de l'image avant upload
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('preview');
    imageInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
            preview.style.display = 'none';
        }
    });
</script>

<style>
    .btn-pink {
        background-color: #ff66b2;
        color: #fff;
    }
    .btn-pink:hover {
        background-color: #ff99cc;
        color: #fff;
    }
</style>

</body>
</html>
