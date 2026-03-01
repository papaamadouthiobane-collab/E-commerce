<?php
session_start();
require_once 'database/db_connection.php';
require_once 'database/depense_db.php';
require_once 'database/categories_db.php';

// On définit l'action par défaut
$action = isset($_GET['action']) ? $_GET['action'] : 'accueil';
include 'header.php';
include 'navbar.php';
?>

<main class="container" style="margin-top: 80px;">
    <?php
    switch ($action) {
        case 'mes_depenses':
    
            include 'views/depenses/index.php'; 
            break;
            
        case 'create_depense':
            include 'views/depenses/create.php';
            break;

        case 'boutique':
            include 'views/pages/produits.php';
            break;

        case 'login':
            include 'views/auth/login.php';
        break;
            
        case 'register':
            include 'views/auth/register.php';
        break;

        case 'accueil':
        default:
            echo "<h1>Bienvenue sur votre gestionnaire</h1>";
            break;
    }
    ?>
</main>

<?php include 'footer.php'; ?>