<?php

$userId = $_SESSION['user_id'];
$catFilter = isset($_GET['categorie']) ? $_GET['categorie'] : null;

if ($catFilter) {
    $depenses = getDepensesByUserAndCategorie($userId, $catFilter);
} else {
    $depenses = getDepensesByUser($userId);
}
$categories = getAllCategories();
$total = 0;
?>

<div class="container mt-4">
    <h2>Mes Dépenses</h2>
    
    <form method="GET" action="index.php" class="mb-3">
        <input type="hidden" name="action" value="mes_depenses">
        <select name="categorie" onchange="this.form.submit()" class="form-select w-25">
            <option value="">Toutes les catégories</option>
            <?php foreach($categories as $c): ?>
                <option value="<?= $c['id'] ?>" <?= $catFilter == $c['id'] ? 'selected' : '' ?>><?= $c['nom'] ?></option>
            <?php endforeach; ?>
        </select>
    </form>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Date</th><th>Description</th><th>Catégorie</th><th>Montant FCFA</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($depenses as $d): $total += $d['montant']; ?>
                <tr>
                    <td><?= $d['date_depense'] ?></td>
                    <td><?= $d['description'] ?></td>
                    <td><?= $d['categorie_nom'] ?></td>
                    <td><?= number_format($d['montant'], 0, ',', ' ') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if(empty($depenses)): ?> <tr><td colspan="4">Aucune dépense enregistrée.</td></tr> <?php endif; ?>
        </tbody>
    </table>
    <h3>Total : <?= number_format($total, 0, ',', ' ') ?> FCFA</h3>
</div>

<hr>
<h4>Récapitulatif par catégorie :</h4>
<ul>
<?php
$recap = [];
foreach($depenses as $d) {
    if(!isset($recap[$d['categorie_nom']])) $recap[$d['categorie_nom']] = 0;
    $recap[$d['categorie_nom']] += $d['montant'];
}
foreach($recap as $nom => $somme): ?>
    <li><?= $nom ?> : <?= number_format($somme, 0, ',', ' ') ?> FCFA</li>
<?php endforeach; ?>
</ul>