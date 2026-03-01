<?php
session_start();
require_once '../../database/db_connection.php';
require_once '../../database/depense_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $montant = $_POST['montant'];
    $description = $_POST['description'];
    $catId = $_POST['categorie_id'];
    $date = $_POST['date_depense'];
    $userId = $_SESSION['user_id']; // Assure-toi de stocker l'ID à la connexion

    if (empty($montant) || empty($description) || $montant <= 0) {
        $_SESSION['error'] = "Veuillez remplir correctement les champs.";
        header('Location: ../../index.php?action=create_depense');
    } else {
        addDepense($montant, $description, $catId, $userId, $date);
        $_SESSION['success'] = "Dépense ajoutée !";
        header('Location: ../../index.php?action=mes_depenses');
    }
}