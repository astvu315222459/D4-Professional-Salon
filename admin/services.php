<?php
/**
 * File: admin/services.php
 * Description: Admin can add, edit, and delete salon services.
 */
session_start();
require_once '../database/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$errors  = [];
$editService = null; // holds data of the service being edited (if any)

// ---------------- DELETE SERVICE ----------------
if (isset($_GET['delete_id'])) {
    $deleteId = (int) $_GET['delete_id'];
    $stmt = $conn->prepare('DELETE FROM services WHERE service_id = ?');
    $stmt->bind_param('i', $deleteId);
    $stmt->execute();
    $stmt->close();
    $message = 'Service deleted successfully.';
}

// ---------------- ADD / UPDATE SERVICE ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    $serviceName = trim($_POST['service_name'] ?? '');
    $price       = trim($_POST['price'] ?? '');
    $duration    = trim($_POST['duration_mins'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status      = $_POST['status'] ?? 'active';

    if ($serviceName === '') { $errors[] = 'Service name is required.'; }
    if (!is_numeric($price) || $price < 0) { $errors[] = 'Please enter a valid price.'; }
    if (!is_numeric($duration) || $duration <= 0) { $errors[] = 'Please enter a valid duration in minutes.'; }

    if (empty($errors)) {
        if ($_POST['action'] === 'add') {
            $stmt = $conn->prepare('INSERT INTO services (service_name, price, duration_mins, description, status) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sddss', $serviceName, $price, $duration, $description, $status);
            $stmt->execute();
            $stmt->close();
            $message = 'Service added successfully.';
        } elseif ($_POST['action'] === 'edit') {
            $serviceId = (int) $_POST['service_id'];
            $stmt = $conn->prepare('UPDATE services SET service_name = ?, price = ?, duration_mins = ?, description = ?, status = ? WHERE service_id = ?');
            $stmt->bind_param('sddssi', $serviceName, $price, $duration, $description, $status, $serviceId);
            $stmt->execute();
            $stmt->close();
            $message = 'Service updated successfully.';
        }
    }
}

// ---------------- Load service for editing ----------------
if (isset($_GET['edit_id'])) {
    $editId = (int) $_GET['edit_id'];
    $stmt = $conn->prepare('SELECT * FROM services WHERE service_id = ?');
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editService = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$services = $conn->query('SELECT * FROM services ORDER BY service_id ASC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Services | D4 Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-body">

<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="sidebar-logo">
            <h2>D4 Admin</h2>
            <span>SALON MANAGEMENT</span>
        </div>
        <nav class="admin-nav">
            <a href="dashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="bookings.php"><i class="fa-solid fa-calendar-check"></i> Bookings</a>
            <a href="services.php" class="active"><i class="fa-solid fa-scissors"></i> Services</a>
            <a href="staff.php"><i class="fa-solid fa-users"></i> Staff</a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <h1>Manage Services</h1>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <ul style="margin-left:20px;">
                    <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Add / Edit Service Form -->
        <div class="admin-panel">
            <div class="panel-header">
                <h3><?php echo $editService ? 'Edit Service' : 'Add New Service'; ?></h3>
            </div>
            <div class="inline-form-card">
                <form method="POST" action="services.php">
                    <input type="hidden" name="action" value="<?php echo $editService ? 'edit' : 'add'; ?>">
                    <?php if ($editService): ?>
                        <input type="hidden" name="service_id" value="<?php echo $editService['service_id']; ?>">
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Service Name <span class="required">*</span></label>
                            <input type="text" name="service_name" value="<?php echo htmlspecialchars($editService['service_name'] ?? ''); ?>" placeholder="e.g. Haircut" required>
                        </div>
                        <div class="form-group">
                            <label>Price (₹) <span class="required">*</span></label>
                            <input type="number" step="0.01" min="0" name="price" value="<?php echo htmlspecialchars($editService['price'] ?? ''); ?>" placeholder="e.g. 300" required>
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Duration (minutes) <span class="required">*</span></label>
                            <input type="number" min="1" name="duration_mins" value="<?php echo htmlspecialchars($editService['duration_mins'] ?? ''); ?>" placeholder="e.g. 30" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="active" <?php echo (isset($editService['status']) && $editService['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($editService['status']) && $editService['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" placeholder="Short description of the service..."><?php echo htmlspecialchars($editService['description'] ?? ''); ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn"><?php echo $editService ? 'Update Service' : 'Add Service'; ?></button>
                        <?php if ($editService): ?>
                            <a href="services.php" class="btn btn-reset" style="text-align:center;">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Services List -->
        <div class="admin-panel">
            <div class="panel-header">
                <h3>All Services</h3>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Service Name</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($services->num_rows > 0): ?>
                            <?php while ($s = $services->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $s['service_id']; ?></td>
                                <td><?php echo htmlspecialchars($s['service_name']); ?></td>
                                <td>₹<?php echo number_format($s['price'], 2); ?></td>
                                <td><?php echo $s['duration_mins']; ?> min</td>
                                <td><span class="status-badge status-<?php echo $s['status'] === 'active' ? 'confirmed' : 'cancelled'; ?>"><?php echo ucfirst($s['status']); ?></span></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="services.php?edit_id=<?php echo $s['service_id']; ?>" class="icon-btn edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                        <a href="services.php?delete_id=<?php echo $s['service_id']; ?>" class="icon-btn delete" title="Delete" onclick="return confirm('Delete this service? This cannot be undone.');"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:30px;">No services added yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>
