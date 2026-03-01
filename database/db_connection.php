<?php
$host = 'localhost'; // Adresse du serveur de base de données
$user = 'root'; // Nom d'utilisateur de la base de données
$password = 'amadou'; // Mot de passe de la base de données
$dbname = 'l2_gl_app_v2';// Nom de la base de données 

//commence un bloc "essayer" pour gerer les erreurs de connexion
// Connexion à la base de données avec PDO
// si une erreur se produit, elle sera attrapée par le bloc "catch"


try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4"; // Data Source Name) indique a pdo ou se connecter et comment
   //declare un tableau d'options pour la connexion PDO
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, //si une erreur se produit, PDO va lancer une exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,//les resultat sont sous forme de tableau associatif
        PDO::ATTR_EMULATE_PREPARES   => false, //utiliser les vraies instructions preparees de mysql , Cela force aussi a PDO à utiliser vraies requêtes préparées pour plus de sécurité.
    ];
    $pdo = new PDO($dsn, $user, $password, $options); //cree l'object pdo $pdo qui permet de comminiquer avec la base 
} catch (PDOException $e) { // si une erreur de connextion survient, ce bloc va la capturer $e contient le message d'erreur
    die("connexion echouée: " . $e->getMessage());
}
?>