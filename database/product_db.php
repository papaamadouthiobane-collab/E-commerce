<?php 

    require 'db_connection.php'; //importe la connexion a la base de donné

    // function pour inserer un produit 
    function create($libelle, $prix, $quantite, $description) {
        global $pdo; // on rend pdo accessible dans la fonction 

        $sql = "INSERT INTO products (libelle, prix, quantite, description)
         VALUES (:libelle, :prix, :quantite, :description)";
        $stmt = $pdo->prepare($sql);
       
        return $stmt->execute([
        'libelle' => $libelle,
        'prix' => $prix,
        'quantite' => $quantite,
        'description' => $description
      ]);

    }

     // sert a modifier un produit existant
    function update($id, $libelle, $prix, $quantite, $description) {
        global $pdo;

        $sql = "UPDATE products SET libelle = :libelle, prix = :prix, quantite = :quantite, description = :description WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        
        return $stmt->execute([
        'libelle' => $libelle,
        'prix' => $prix,
        'quantite' => $quantite,
        'description' => $description
      ]);
    }
// supprimer un produit selon son ID
    function delete($id) {
        global $pdo;

        $sql = "DELETE FROM products WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        return $stmt->execute(['id' => $id]);
    } 


 // elle recupére tous les produits
    function getAll() {
        global $pdo;

        $sql = "SELECT * FROM products";
        $stmt = $pdo->query($sql);
        return $stmt->fetchAll();
    }

// elle recupere un seule produit
    function getById($id) {
        global $pdo;

        $sql = "SELECT * FROM products WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(); // retourne une seule ligne
    }