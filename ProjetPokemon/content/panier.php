<h2 class="mb-4 text-center" style="color:#d63384;">Votre Panier 💖</h2>

<?php if (empty($_SESSION['cart'])): ?>
    <p class="text-center" style="color:#b30059;">Votre panier est vide 😢</p>
<?php else: ?>
    <form method="post" action="index.php?page=panier">
        <table class="table table-striped table-hover align-middle">
            <thead style="background:#ff66b2; color:#fff;">
                <tr>
                    <th>Image</th>
                    <th>Nom</th>
                    <th>Prix</th>
                    <th>Quantité</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total = 0;
                foreach ($_SESSION['cart'] as $index => $item):
                    $subtotal = $item['prix'] * $item['quantite'];
                    $total += $subtotal;
                ?>
                    <tr>
                        <td>
                            <?php if ($item['image']): ?>
                                <img src="admin/assets/images/<?= htmlspecialchars($item['image']) ?>" width="50" alt="<?= htmlspecialchars($item['nom']) ?>" style="border-radius:10px;">
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($item['nom']) ?></td>
                        <td style="color:#ff66b2; font-weight:bold;"><?= number_format($item['prix'], 2) ?> €</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <button type="submit" name="decrease" value="<?= $index ?>" class="btn btn-sm btn-outline-pink me-1" style="border-radius:12px;">-</button>
                                <span class="mx-2"><?= $item['quantite'] ?></span>
                                <button type="submit" name="increase" value="<?= $index ?>" class="btn btn-sm btn-outline-pink ms-1" style="border-radius:12px;">+</button>
                            </div>
                        </td>
                        <td style="color:#d63384; font-weight:bold;"><?= number_format($subtotal, 2) ?> €</td>
                        <td>
                            <button type="submit" name="remove" value="<?= $index ?>" class="btn btn-sm btn-danger" style="border-radius:12px;">Supprimer</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="d-flex justify-content-between mt-4">
            <button type="submit" name="clear_cart" class="btn btn-outline-danger" style="border-radius:12px;">Vider le panier 🗑</button>
            <button type="submit" name="checkout" class="btn btn-success" style="border-radius:12px;">Passer la commande ✨</button>
        </div>

    </form>

    <h4 class="mt-3 text-end" style="color:#d63384;">Total : <?= number_format($total, 2) ?> €</h4>
<?php endif; ?>

<style>
    .btn-outline-pink {
        color: #ff66b2;
        border-color: #ff66b2;
        background-color: transparent;
    }
    .btn-outline-pink:hover {
        background-color: #ffccf2;
        color: #b30059;
        border-color: #ff66b2;
    }
</style>
