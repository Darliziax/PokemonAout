<?php
// Démarrer la session si nécessaire
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../src/php/db/db_pg_connect.php";

// Sécurité : accès admin uniquement
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php?page=login");
    exit();
}

$message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = trim($_POST['nom']);
    $prix = trim($_POST['prix']);
    $quantite = trim($_POST['quantite']);

    // Gestion de l'image
    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $targetDir = __DIR__ . "/../assets/images/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        $filename = basename($_FILES['image']['name']);
        $imagePath = $targetDir . $filename;
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
        $imagePath = $filename; // ne garder que le nom
    }

    if ($nom && $prix !== '' && $quantite !== '') {
        try {
            $stmt = $db->prepare("INSERT INTO pokemon (nom, prix, quantite, image) VALUES (:nom, :prix, :quantite, :image)");
            $stmt->execute([
                ':nom' => $nom,
                ':prix' => $prix,
                ':quantite' => $quantite,
                ':image' => $imagePath
            ]);
            header("Location: index.php?page=dashboard&msg=Pokémon+ajouté+avec+✨+succès");
            exit();
        } catch (PDOException $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    } else {
        $message = "Veuillez remplir tous les champs, s'il vous plaît 💖";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Pokémon ✨</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #ffe6f0;
        }
        .container {
            background-color: #fff0f8;
            border-radius: 15px;
            padding: 30px;
            margin-top: 30px;
            box-shadow: 0 8px 16px rgba(255, 182, 193, 0.4);
        }
        h1 {
            color: #ff69b4;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-success {
            background-color: #ff85c0;
            border-color: #ff85c0;
        }
        .btn-success:hover {
            background-color: #ff4da6;
            border-color: #ff4da6;
        }
        .btn-secondary {
            background-color: #f9c0d9;
            border-color: #f9c0d9;
            color: #fff;
        }
        .btn-secondary:hover {
            background-color: #f79ecf;
            border-color: #f79ecf;
        }
        .form-control {
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Ajouter un Pokémon 💖</h1>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom du Pokémon</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix (€)</label>
            <input type="number" step="0.01" name="prix" id="prix" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="quantite" class="form-label">Quantité</label>
            <input type="number" name="quantite" id="quantite" class="form-control" value="0" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image (optionnelle)</label>
            <input type="file" name="image" id="image" class="form-control" accept="image/*">
            <img id="preview" style="max-width:150px; margin-top:10px; display:none;" />
        </div>

        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">✨ Ajouter ✨</button>
            <a href="index.php?page=dashboard" class="btn btn-secondary">↩ Retour</a>
        </div>
    </form>
</div>

<script>
    const imageInput = document.getElementById('image');
    const preview = document.getElementById('preview');

    imageInput.addEventListener('change', function(){
        const file = this.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = function(e){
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

</body>
</html>
