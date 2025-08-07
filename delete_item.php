<?php
require_once 'db.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php?error=invalid_id');
    exit;
}

$item_id = (int)$_GET['id'];

try {
    // First, check if the item exists
    $check_stmt = $pdo->prepare("SELECT * FROM borrowed_items WHERE id = ?");
    $check_stmt->execute([$item_id]);
    $item = $check_stmt->fetch();
    
    if (!$item) {
        header('Location: index.php?error=item_not_found');
        exit;
    }
    
    // Delete the item
    $delete_stmt = $pdo->prepare("DELETE FROM borrowed_items WHERE id = ?");
    $delete_stmt->execute([$item_id]);
    
    // Check if the deletion was successful
    if ($delete_stmt->rowCount() > 0) {
        header('Location: index.php?success=deleted');
    } else {
        header('Location: index.php?error=delete_failed');
    }
    
} catch (PDOException $e) {
    error_log("Database error in delete_item.php: " . $e->getMessage());
    header('Location: index.php?error=database_error');
}

exit;
?>
