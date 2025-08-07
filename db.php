<?php
// Database configuration
$host = 'localhost';
$dbname = 'borrow-manager';
$username = 'root'; // Change this to your MySQL username
$password = '';     // Change this to your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Helper function to format dates
function formatDate($date) {
    return date('M j, Y', strtotime($date));
}

// Helper function to check if item is overdue
function isOverdue($due_date, $status) {
    return $status === 'borrowed' && strtotime($due_date) < strtotime('today');
}

// Helper function to get days until due
function getDaysUntilDue($due_date) {
    $today = new DateTime();
    $due = new DateTime($due_date);
    $diff = $today->diff($due);
    
    if ($due < $today) {
        return -$diff->days; // Negative for overdue
    }
    return $diff->days;
}
?>
