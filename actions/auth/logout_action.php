//déconnecter lutilisateur
<?php
session_start();
session_destroy();
header('Location: /views/auth/login.php');
exit();

// session_start(); // Démarre la session pour accéder aux données de session
// session_destroy(); // supprime toutes les données de session, y compris les informations de l'utilisateur connecté quand l'utilisateur se déconnecte
// header('Location: /views/auth/login.php'); // Redirige vers la page de connexion
// exit(); // Termine l'exécution du script après la redirection