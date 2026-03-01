<header data-bs-theme="dark">
    <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">L2GL APP</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="nav-link <?= !isset($_GET['action']) ? 'active' : '' ?>" href="index.php">Accueil</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= (isset($_GET['action']) && $_GET['action'] == 'boutique') ? 'active' : '' ?>" href="index.php?action=boutique">Produits</a>
                    </li>

                    <?php if (isset($_SESSION['username'])): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['action']) && $_GET['action'] == 'mes_depenses') ? 'active' : '' ?>" href="index.php?action=mes_depenses">Mes Dépenses</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= (isset($_GET['action']) && $_GET['action'] == 'create_depense') ? 'active' : '' ?>" href="index.php?action=create_depense">Ajouter Dépense</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=login">connexion</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php?action=register">Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>

                <?php if (isset($_SESSION['username'])): ?>
                    <div class="d-flex align-items-center">
                        <span class="text-white me-3 small">👤 <?= htmlspecialchars($_SESSION['username']) ?></span>
                        <form class="d-flex" action="actions/auth/logout_action.php" method="post">
                            <button class="btn btn-outline-danger btn-sm" type="submit">Deconnexion</button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>
</header>