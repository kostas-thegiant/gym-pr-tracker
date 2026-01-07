<?php
require 'db.php';

// Check if an ID is provided in the URL (e.g., delete.php?id=5)
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepared Statement again for safety
    $stmt = $pdo->prepare("DELETE FROM personal_records WHERE id = ?");
    $stmt->execute([$id]);
}

// Redirect back to index
header("Location: index.php");
exit();
?>
