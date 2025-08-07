<?php
require_once 'db.php';

// Check if ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php?error=invalid_id');
    exit;
}

$item_id = (int)$_GET['id'];

try {
    // First, check if the item exists and is currently borrowed
    $check_stmt = $pdo->prepare("SELECT * FROM borrowed_items WHERE id = ? AND status = 'borrowed'");
    $check_stmt->execute([$item_id]);
    $item = $check_stmt->fetch();
    
    if (!$item) {
        header('Location: index.php?error=item_not_found');
        exit;
    }
    
    // Update the item status to returned
    $update_stmt = $pdo->prepare("
        UPDATE borrowed_items 
        SET status = 'returned', returned_at = CURRENT_TIMESTAMP 
        WHERE id = ?
    ");
    
    $update_stmt->execute([$item_id]);
    
    // Check if the update was successful
    if ($update_stmt->rowCount() > 0) {
        header('Location: index.php?success=returned');
    } else {
        header('Location: index.php?error=update_failed');
    }
    
} catch (PDOException $e) {
    error_log("Database error in return_item.php: " . $e->getMessage());
    header('Location: index.php?error=database_error');
}

exit;
?>
