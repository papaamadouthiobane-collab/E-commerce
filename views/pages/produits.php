<?php 
$pageTitle = "Produits - L2GL_APP_V2";
// la liste et le prix
$products = [
    ['id' => 1, 'libelle' => 'Ordinateur', 'prix' => 450000],
    ['id' => 2, 'libelle' => 'Téléphone', 'prix' => 150000]
];
?>

<div class="container mt-5">
    <div class="pt-4">
        <h1>Liste des produits</h1>
        <div>
            <a href="index.php?action=add_product" class="btn btn-primary mb-3">Ajouter un produit</a>
        </div>

        <?php if(empty($products)): ?>
            <p>Aucun produit disponible.</p>
        <?php else: ?>
            <div class="row">
                <?php foreach ($products as $product): ?>
                    <div class="col-md-4">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-body">
                                <div class="text-center my-3">
                                    <img src="assets/shping.webp" class="img-fluid rounded" alt="Produit" onerror="this.src='https://via.placeholder.com/300x350'">
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <h3 class="card-title h5"><?php echo htmlspecialchars($product['libelle']); ?></h3>
                                    <p class="card-text text-primary fw-bold"><?php echo number_format($product['prix'], 0, ',', ' '); ?> FCFA</p>
                                </div>
                                <a href="index.php?action=product_details&id=<?= $product['id']; ?>" class="btn btn-outline-primary w-100 mt-3">Voir plus</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    img {
        width: 100%;
        height: 250px;
        object-fit: cover;
    }
</style>