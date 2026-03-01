<?php
//inclut le fichier db_connecton.php pour pouvoir utiliser $pdo et la session
//sans ca tu ne pourras pas parler a la base de donnee
//require --> si le fichier est absent, le script s'arrete avec une erreur fatale
require 'db_connection.php';
 
//fonction pour recuperer un utilisateur par son email  
Function getUserByEmail($email) {
    global $pdo; //utilise la variable globale $pdo definie dans db_connection.php
    $sql = "SELECT * FROM users WHERE email = :email";//requete sql pour chercher un utilisateur par email
    $stmt = $pdo->prepare($sql);//preparer la requete $stmt est un objet qui contient la requete preparee  “Quand la requête SQL verra :email, utilise la valeur contenue dans la variable $email.”                              
    $stmt->bindParam(':email', $email);//bindParam sert à attacher une variable PHP à un paramètre SQL
    $stmt->execute(); //execute la requete sur la base de donnee
    return $stmt->fetch(); //recupere la  premiere ligne du resultat sous forme de tableau associatif et la retourne
}
//fonction pour enregistrer un nouvel utilisateur dans la base de donnee 
function registerUser($username, $firstname, $email, $password) {
    global $pdo;
    $sql = "INSERT INTO users (username, firstname, email, password) VALUES (:username, :firstname, :email, :password)";//requete sql pour inserer un nouvel utilisateur
    $stmt = $pdo->prepare($sql);//preparer la requete pour l'excuter plus ensuite 
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':firstname', $firstname); //remplace les parametres dans sql par les valeurs reelles passees a la fonction
    $stmt->bindParam(':email', $email); 
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT );// hashage du mot de passe avant de l'enregistrer dans la base de données (PASSWORD_BCRYPT est un algorithme de hachage sécurisé)
    $stmt->bindParam(':password', $hashedPassword); //Associe le mot de passe haché à la requête SQL.
    return $stmt->execute(); //execution l'insertion dans la base de donnee returne true si reussie sinon false:
}
//fonction pour recuperer le nom d'utilisateur et prenom par id:
function getfullnameById($id) {
    global $pdo;
    //requete sql pour recuperer le nom d'utilisateur et prenom par id
    $sql = "SELECT username, firstname FROM users WHERE id = :id";
    $stmt = $pdo->prepare($sql); 
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $user = $stmt->fetch();//recupere le resultat dans un tableau  associatif
    return $user ? $user['firstname'] . ' ' . $user['username'] : null; //si l'utilisateur existe, retourne "prenom nom", sinon retourne null 
    }
?>

