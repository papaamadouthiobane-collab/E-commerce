<?php
session_start();
require_once '../../database/db_connection.php';
require_once '../../database/depense_db.php';
// 1. Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../index.php?action=login');
    exit();
}
// 2. Vérifier si l'ID de la dépense est présent dans l'URL (GET):
if (isset($_GET['id'])) {
    $depenseId = $_GET['id'];
    $userId = $_SESSION['user_id'];

    global $pdo;

    // 3. SÉCURITÉ : On vérifie que la dépense appartient bien à l'utilisateur connecté
    $check = $pdo->prepare("SELECT id FROM depenses WHERE id = ? AND user_id = ?");
    $check->execute([$depenseId, $userId]);
    
    if ($check->rowCount() > 0) {
        // 4. Suppression
        $stmt = $pdo->prepare("DELETE FROM depenses WHERE id = ?");
        $stmt->execute([$depenseId]);
        $_SESSION['success'] = "Dépense supprimée avec succès.";
    } else {
        $_SESSION['error'] = "Vous n'avez pas l'autorisation de supprimer cette dépense.";
    }
}

// 5. Redirection vers la liste
header('Location: ../../index.php?action=mes_depenses');
exit();