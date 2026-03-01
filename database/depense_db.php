<?php
function addDepense($montant, $description, $categorieId, $userId, $dateDepense) {
    global $pdo;
    $sql = "INSERT INTO depenses (montant, description, categorie_id, user_id, date_depense)  VALUES (?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    return $stmt->execute([$montant, $description, $categorieId, $userId, $dateDepense]);
}

function getDepensesByUser($userId) {
    global $pdo;
    $sql = "SELECT d.*, c.nom as categorie_nom 
            FROM depenses d 
            JOIN categories c ON d.categorie_id = c.id 
            WHERE d.user_id = ? 
            ORDER BY d.date_depense DESC";
 $stmt = $pdo->prepare($sql);
       $stmt->execute([$userId]);
      return $stmt->fetchAll();
}

function getDepensesByUserAndCategorie($userId, $categorieId) {
    global $pdo;
       $sql = "SELECT d.*, c.nom as categorie_nom 
            FROM depenses d 
            JOIN categories c ON d.categorie_id = c.id 
            WHERE d.user_id = ? AND d.categorie_id = ? 
            ORDER BY d.date_depense DESC";
 $stmt = $pdo->prepare($sql);
    $stmt->execute([$userId, $categorieId]);
    return $stmt->fetchAll();
}