<?php
function getAllCategories() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY nom ASC");
    return $stmt->fetchAll();
}