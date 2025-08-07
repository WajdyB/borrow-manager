<?php
require_once 'db.php';

$page_title = 'Dashboard';

// Get filter and sort parameters
$status_filter = $_GET['status'] ?? 'all';
$sort_by = $_GET['sort'] ?? 'newest';

// Build query based on filters
$where_clause = '';
$params = [];

if ($status_filter !== 'all') {
    $where_clause = 'WHERE status = ?';
    $params[] = $status_filter;
}

// Build ORDER BY clause
$order_clause = '';
switch ($sort_by) {
    case 'newest':
        $order_clause = 'ORDER BY created_at DESC';
        break;
    case 'oldest':
        $order_clause = 'ORDER BY created_at ASC';
        break;
    case 'due-soon':
        $order_clause = 'ORDER BY due_date ASC';
        break;
    case 'alphabetical':
        $order_clause = 'ORDER BY item_name ASC';
        break;
    default:
        $order_clause = 'ORDER BY created_at DESC';
}

// Get all items
$stmt = $pdo->prepare("SELECT * FROM borrowed_items $where_clause $order_clause");
$stmt->execute($params);
$items = $stmt->fetchAll();

// Get statistics
$stats_stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN status = 'borrowed' THEN 1 ELSE 0 END) as borrowed,
        SUM(CASE WHEN status = 'returned' THEN 1 ELSE 0 END) as returned,
        SUM(CASE WHEN status = 'borrowed' AND due_date < CURDATE() THEN 1 ELSE 0 END) as overdue
    FROM borrowed_items
");
$stats = $stats_stmt->fetch();

// Handle success/error messages
$message = '';
$message_type = '';
if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'added':
            $message = 'Item added successfully!';
            $message_type = 'success';
            break;
        case 'returned':
            $message = 'Item marked as returned!';
            $message_type = 'success';
            break;
        case 'deleted':
            $message = 'Item deleted successfully!';
            $message_type = 'success';
            break;
    }
}

include 'templates/header.php';
?>

<!-- Toast Container -->
<div class="toast-container"></div>

<!-- Success/Error Messages -->
<?php if ($message): ?>
<div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show" role="alert">
    <i class="bi bi-check-circle me-2"></i>
    <?php echo htmlspecialchars($message); ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Dashboard Header -->
<div class="row mb-4">
    <div class="col-12">
        <h1 class="display-6 mb-3">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
        </h1>
        <p class="lead text-muted">Track and manage borrowed items efficiently</p>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stats-card">
            <div class="card-body text-center">
                <div class="stats-number"><?php echo $stats['total']; ?></div>
                <div>Total Items</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-warning text-dark">
            <div class="card-body text-center">
                <div class="stats-number"><?php echo $stats['borrowed']; ?></div>
                <div>Currently Borrowed</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <div class="stats-number"><?php echo $stats['returned']; ?></div>
                <div>Returned</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card bg-danger text-white">
            <div class="card-body text-center">
                <div class="stats-number"><?php echo $stats['overdue']; ?></div>
                <div>Overdue</div>
            </div>
        </div>
    </div>
</div>

<!-- Controls -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="input-group">
            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" class="form-control" id="searchInput" placeholder="Search items or borrowers...">
        </div>
    </div>
    <div class="col-md-3">
        <select class="form-select" id="sortSelect">
            <option value="newest" <?php echo $sort_by === 'newest' ? 'selected' : ''; ?>>Newest First</option>
            <option value="oldest" <?php echo $sort_by === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
            <option value="due-soon" <?php echo $sort_by === 'due-soon' ? 'selected' : ''; ?>>Due Soon</option>
            <option value="alphabetical" <?php echo $sort_by === 'alphabetical' ? 'selected' : ''; ?>>Alphabetical</option>
        </select>
    </div>
    <div class="col-md-3 text-end">
        <a href="add_item.php" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add New Item
        </a>
    </div>
</div>

<!-- Filter Buttons -->
<div class="mb-4">
    <div class="btn-group" role="group">
        <button type="button" class="btn btn-outline-primary filter-btn <?php echo $status_filter === 'all' ? 'active' : ''; ?>" data-filter="all">
            All Items
        </button>
        <button type="button" class="btn btn-outline-warning filter-btn <?php echo $status_filter === 'borrowed' ? 'active' : ''; ?>" data-filter="borrowed">
            Borrowed
        </button>
        <button type="button" class="btn btn-outline-success filter-btn <?php echo $status_filter === 'returned' ? 'active' : ''; ?>" data-filter="returned">
            Returned
        </button>
        <button type="button" class="btn btn-outline-danger filter-btn" data-filter="overdue">
            Overdue
        </button>
    </div>
    <small class="text-muted ms-3" id="itemCount">
        Showing <?php echo count($items); ?> of <?php echo $stats['total']; ?> items
    </small>
</div>

<!-- Items Grid -->
<div class="row" id="itemsContainer">
    <?php if (empty($items)): ?>
        <div class="col-12">
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <h3>No items found</h3>
                <p>Start by adding your first borrowed item.</p>
                <a href="add_item.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Add First Item
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <?php
            $is_overdue = isOverdue($item['due_date'], $item['status']);
            $days_until_due = getDaysUntilDue($item['due_date']);
            $status_class = $item['status'];
            if ($is_overdue) $status_class = 'overdue';
            ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card item-card h-100" 
                     data-status="<?php echo $status_class; ?>"
                     data-due="<?php echo $item['due_date']; ?>"
                     data-created="<?php echo $item['created_at']; ?>">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="card-title item-name mb-0">
                                <?php echo htmlspecialchars($item['item_name']); ?>
                            </h5>
                            <span class="badge status-badge <?php 
                                if ($is_overdue) echo 'status-overdue';
                                elseif ($item['status'] === 'returned') echo 'status-returned';
                                else echo 'status-borrowed';
                            ?>">
                                <?php 
                                if ($is_overdue) {
                                    echo 'Overdue (' . abs($days_until_due) . ' days)';
                                } else {
                                    echo ucfirst($item['status']);
                                }
                                ?>
                            </span>
                        </div>
                        
                        <p class="card-text">
                            <strong class="borrower-name"><?php echo htmlspecialchars($item['borrower_name']); ?></strong>
                            <?php if ($item['contact_info']): ?>
                                <br>
                                <small class="contact-info">
                                    <i class="bi bi-envelope me-1"></i>
                                    <?php echo htmlspecialchars($item['contact_info']); ?>
                                </small>
                            <?php endif; ?>
                        </p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-calendar me-1"></i>
                                Due: 
                                <span class="due-date <?php 
                                    if ($is_overdue) echo 'due-today';
                                    elseif ($days_until_due <= 3 && $item['status'] === 'borrowed') echo 'due-soon';
                                ?>">
                                    <?php echo formatDate($item['due_date']); ?>
                                    <?php if ($item['status'] === 'borrowed' && !$is_overdue): ?>
                                        (<?php echo $days_until_due; ?> day<?php echo $days_until_due != 1 ? 's' : ''; ?>)
                                    <?php endif; ?>
                                </span>
                            </small>
                            <br>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                Added: <?php echo formatDate($item['created_at']); ?>
                            </small>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <?php if ($item['status'] === 'borrowed'): ?>
                                <button class="btn btn-success btn-sm btn-return" 
                                        data-item-id="<?php echo $item['id']; ?>"
                                        data-item-name="<?php echo htmlspecialchars($item['item_name']); ?>">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Mark Returned
                                </button>
                            <?php endif; ?>
                            
                            <button class="btn btn-outline-danger btn-sm btn-delete" 
                                    data-item-id="<?php echo $item['id']; ?>"
                                    data-item-name="<?php echo htmlspecialchars($item['item_name']); ?>">
                                <i class="bi bi-trash me-1"></i>
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'templates/footer.php'; ?>
