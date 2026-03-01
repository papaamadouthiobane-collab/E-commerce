<?php 
session_start();
$pageTitle = "Inscription";
include '../../header.php'; 
include '../../navbar.php'; 
?>
<main class="container mt-5">
    <h1>Inscrivez-vous</h1>
    <form action="../../actions/auth/register_action.php" method="POST">
        <div class="mb-3">
            <label>Nom d'utilisateur</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="firstname" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">S'inscrire</button>
    </form>
</main>
<?php include '../../footer.php'; ?>