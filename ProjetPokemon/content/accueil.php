<?php
require_once __DIR__ . '/../admin/src/php/db/db_pg_connect.php';
require_once __DIR__ . '/../admin/src/php/classes/Pokemon.class.php';
require_once __DIR__ . '/../admin/src/php/classes/PokemonDAO.class.php';

$dao = new PokemonDAO($db);

// Récupération des Pokémon
$pokemons = $dao->getAll();

// Récupération des commandes
$commandes = [];
if (isset($_SESSION['user_id'])) {
    $commandeStmt = $db->prepare("SELECT * FROM commandes WHERE user_id = :user_id ORDER BY date_commande DESC");
    $commandeStmt->execute([':user_id' => $_SESSION['user_id']]);
    $commandes = $commandeStmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<div class="container mt-4">
    <h2 class="text-center mb-4" style="color:#d63384;">Nos Pokémon à vendre ✨</h2>

    <!-- Liste des Pokémon -->
    <div class="row g-4">
        <?php foreach ($pokemons as $pokemon): ?>
            <div class="col-md-4">
                <div class="card shadow-sm border-0 h-100" style="border-radius: 20px; background:#ffe6f0;">
                    <img src="admin/assets/images/<?= htmlspecialchars($pokemon->getImage()) ?>" 
                         class="card-img-top" 
                         alt="<?= htmlspecialchars($pokemon->getNom()) ?>" 
                         style="height:200px; object-fit:cover; border-radius: 20px 20px 0 0;">
                    <div class="card-body text-center">
                        <h5 class="card-title" style="color:#d63384; font-weight:bold;"><?= htmlspecialchars($pokemon->getNom()) ?></h5>
                        <p class="fw-bold" style="color:#ff66b2; font-size:1.2rem;">
                            <?= number_format($pokemon->getPrix(), 2) ?> €
                        </p>
                        <p style="color:#ff66b2;">Stock : <?= htmlspecialchars($pokemon->getQuantite()) ?></p>
                        
                        <?php if (isset($_SESSION['user'])): ?>
                            <form method="post" action="index.php?page=accueil">
                                <input type="hidden" name="id" value="<?= $pokemon->getId() ?>">
                                <input type="hidden" name="nom" value="<?= $pokemon->getNom() ?>">
                                <input type="hidden" name="prix" value="<?= $pokemon->getPrix() ?>">
                                <input type="hidden" name="image" value="<?= $pokemon->getImage() ?>">
                                <button type="submit" name="add_to_cart" class="btn btn-success w-100" style="background:#ff99cc; border:none; border-radius:15px;">
                                    🛒 Ajouter au panier
                                </button>
                            </form>
                        <?php else: ?>
                            <a href="index.php?page=login" class="btn btn-outline-primary w-100" style="border-radius:15px; color:#ff66b2; border-color:#ff66b2;">
                                Connectez-vous pour acheter
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Section Commandes -->
    <h3 class="text-center mt-5" style="color:#d63384;">Vos Commandes 💖</h3>
    <?php if (!empty($commandes)): ?>
        <div class="list-group">
            <?php foreach ($commandes as $commande): ?>
                <div class="list-group-item mb-3" style="border-radius:15px; background:#ffe6f0;">
                    <h5 class="mb-1" style="color:#d63384;">
                        Commande #<?= htmlspecialchars($commande['id']) ?> - <?= htmlspecialchars($commande['date_commande']) ?>
                    </h5>
                    <p style="color:#ff66b2;"><strong>Total :</strong> <?= number_format($commande['total'], 2) ?> €</p>
                    <ul>
                        <?php
                        $detailsStmt = $db->prepare("
                            SELECT cd.quantite, p.nom, cd.prix
                            FROM commande_details cd
                            JOIN pokemon p ON cd.pokemon_id = p.id
                            WHERE cd.commande_id = :commande_id
                        ");
                        $detailsStmt->execute([':commande_id' => $commande['id']]);
                        $details = $detailsStmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($details as $detail):
                        ?>
                            <li style="color:#ff66b2;">
                                <?= htmlspecialchars($detail['quantite']) ?> x <?= htmlspecialchars($detail['nom']) ?> - <?= number_format($detail['prix'], 2) ?> € chacune
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p class="text-center" style="color:#ff66b2;">Aucune commande passée pour le moment.</p>
    <?php endif; ?>
</div>
