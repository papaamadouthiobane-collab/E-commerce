<?php 
session_start();
$login = true;
$pageTitle = "Connexion - Mon Site";
include '../../header.php';
include '../../navbar.php'; 
$errorMessage = $_SESSION['error'] ?? null;
unset($_SESSION['error']);
?>

<main class="container mt-5">
    <h1>Connectez-vous</h1>
    <form action="../../actions/auth/login_action.php" method="POST">
        <?php if ($errorMessage): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" class="form-control" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>
</main>
<?php include '../../footer.php'; ?>