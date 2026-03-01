<?php
if (!isset($_SESSION['username'])) { header('Location: index.php?action=login'); exit(); }
$categories = getAllCategories();
?>
<div class="container mt-4">
    <h2>Ajouter une dépense</h2>
    <?php if(isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="actions/depenses/create_action.php" method="POST">
        <div class="mb-3">
            <label>Montant (FCFA)</label>
            <input type="number" name="montant" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <input type="text" name="description" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Catégorie</label>
            <select name="categorie_id" class="form-select">
                <?php foreach($categories as $c): ?>
                    <option value="<?= $c['id'] ?>"><?= $c['nom'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date_depense" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <button type="submit" class="btn btn-success">Ajouter</button>
    </form>
</div>