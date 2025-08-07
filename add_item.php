<?php
require_once 'db.php';

$page_title = 'Add New Item';
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input
    $item_name = trim($_POST['item_name'] ?? '');
    $borrower_name = trim($_POST['borrower_name'] ?? '');
    $contact_info = trim($_POST['contact_info'] ?? '');
    $due_date = $_POST['due_date'] ?? '';
    
    // Validation
    if (empty($item_name)) {
        $errors[] = 'Item name is required.';
    }
    
    if (empty($borrower_name)) {
        $errors[] = 'Borrower name is required.';
    }
    
    if (empty($due_date)) {
        $errors[] = 'Due date is required.';
    } elseif (strtotime($due_date) < strtotime('today')) {
        $errors[] = 'Due date must be today or in the future.';
    }
    
    // If no errors, insert into database
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("
                INSERT INTO borrowed_items (item_name, borrower_name, contact_info, due_date) 
                VALUES (?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $item_name,
                $borrower_name,
                $contact_info ?: null,
                $due_date
            ]);
            
            // Redirect to dashboard with success message
            header('Location: index.php?success=added');
            exit;
            
        } catch (PDOException $e) {
            $errors[] = 'Database error: ' . $e->getMessage();
        }
    }
}

include 'templates/header.php';
?>

<!-- Page Header -->
<div class="row mb-4">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active">Add New Item</li>
            </ol>
        </nav>
        <h1 class="display-6 mb-3">
            <i class="bi bi-plus-circle me-2"></i>
            Add New Borrowed Item
        </h1>
        <p class="lead text-muted">Record a new item that has been borrowed</p>
    </div>
</div>

<!-- Error Messages -->
<?php if (!empty($errors)): ?>
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i>
    <strong>Please fix the following errors:</strong>
    <ul class="mb-0 mt-2">
        <?php foreach ($errors as $error): ?>
            <li><?php echo htmlspecialchars($error); ?></li>
        <?php endforeach; ?>
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Add Item Form -->
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow">
            <div class="card-body p-4">
                <form method="POST" class="needs-validation" novalidate>
                    <!-- Item Name -->
                    <div class="mb-3">
                        <label for="item_name" class="form-label">
                            <i class="bi bi-box me-1"></i>
                            Item Name *
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="item_name" 
                               name="item_name" 
                               value="<?php echo htmlspecialchars($_POST['item_name'] ?? ''); ?>"
                               placeholder="e.g., MacBook Charger, Arduino Kit, Physics Textbook"
                               required>
                        <div class="invalid-feedback">
                            Please provide a valid item name.
                        </div>
                        <div class="form-text">
                            Enter a descriptive name for the borrowed item.
                        </div>
                    </div>

                    <!-- Borrower Name -->
                    <div class="mb-3">
                        <label for="borrower_name" class="form-label">
                            <i class="bi bi-person me-1"></i>
                            Borrower Name *
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="borrower_name" 
                               name="borrower_name" 
                               value="<?php echo htmlspecialchars($_POST['borrower_name'] ?? ''); ?>"
                               placeholder="e.g., John Smith"
                               required>
                        <div class="invalid-feedback">
                            Please provide the borrower's name.
                        </div>
                    </div>

                    <!-- Contact Info -->
                    <div class="mb-3">
                        <label for="contact_info" class="form-label">
                            <i class="bi bi-envelope me-1"></i>
                            Contact Information
                            <small class="text-muted">(optional)</small>
                        </label>
                        <input type="text" 
                               class="form-control" 
                               id="contact_info" 
                               name="contact_info" 
                               value="<?php echo htmlspecialchars($_POST['contact_info'] ?? ''); ?>"
                               placeholder="e.g., john@email.com, +1234567890">
                        <div class="form-text">
                            Email address or phone number to contact the borrower.
                        </div>
                    </div>

                    <!-- Due Date -->
                    <div class="mb-4">
                        <label for="due_date" class="form-label">
                            <i class="bi bi-calendar me-1"></i>
                            Due Date *
                        </label>
                        <input type="date" 
                               class="form-control" 
                               id="due_date" 
                               name="due_date" 
                               value="<?php echo htmlspecialchars($_POST['due_date'] ?? ''); ?>"
                               min="<?php echo date('Y-m-d'); ?>"
                               required>
                        <div class="invalid-feedback">
                            Please select a valid due date.
                        </div>
                        <div class="form-text">
                            When should this item be returned?
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-outline-secondary me-md-2">
                            <i class="bi bi-arrow-left me-1"></i>
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            Add Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Quick Add Tips -->
<div class="row mt-5">
    <div class="col-12">
        <div class="card bg-light">
            <div class="card-body">
                <h5 class="card-title">
                    <i class="bi bi-lightbulb me-2"></i>
                    Quick Tips
                </h5>
                <div class="row">
                    <div class="col-md-4">
                        <h6><i class="bi bi-check-circle text-success me-1"></i> Be Specific</h6>
                        <p class="small text-muted">Use descriptive names like "MacBook Pro Charger" instead of just "Charger".</p>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="bi bi-clock text-warning me-1"></i> Set Realistic Dates</h6>
                        <p class="small text-muted">Choose due dates that give enough time but encourage timely returns.</p>
                    </div>
                    <div class="col-md-4">
                        <h6><i class="bi bi-envelope text-info me-1"></i> Add Contact Info</h6>
                        <p class="small text-muted">Including contact information helps with follow-ups and reminders.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'templates/footer.php'; ?>
