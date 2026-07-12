<?php
/**
 * File: admin/staff.php
 * Description: Admin can add, edit, and delete salon staff members.
 */
session_start();
require_once '../database/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';
$errors  = [];
$editStaff = null;

// ---------------- DELETE STAFF ----------------
if (isset($_GET['delete_id'])) {
    $deleteId = (int) $_GET['delete_id'];
    $stmt = $conn->prepare('DELETE FROM staff WHERE staff_id = ?');
    $stmt->bind_param('i', $deleteId);
    $stmt->execute();
    $stmt->close();
    $message = 'Staff member deleted successfully.';
}

// ---------------- ADD / UPDATE STAFF ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    $staffName = trim($_POST['staff_name'] ?? '');
    $role      = trim($_POST['role'] ?? '');
    $mobile    = trim($_POST['mobile_number'] ?? '');
    $status    = $_POST['status'] ?? 'active';

    if (strlen($staffName) < 3) { $errors[] = 'Please enter a valid staff name.'; }
    if ($mobile !== '' && !preg_match('/^[6-9]\d{9}$/', $mobile)) { $errors[] = 'Please enter a valid 10-digit mobile number.'; }

    if (empty($errors)) {
        if ($_POST['action'] === 'add') {
            $stmt = $conn->prepare('INSERT INTO staff (staff_name, role, mobile_number, status) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $staffName, $role, $mobile, $status);
            $stmt->execute();
            $stmt->close();
            $message = 'Staff member added successfully.';
        } elseif ($_POST['action'] === 'edit') {
            $staffId = (int) $_POST['staff_id'];
            $stmt = $conn->prepare('UPDATE staff SET staff_name = ?, role = ?, mobile_number = ?, status = ? WHERE staff_id = ?');
            $stmt->bind_param('ssssi', $staffName, $role, $mobile, $status, $staffId);
            $stmt->execute();
            $stmt->close();
            $message = 'Staff member updated successfully.';
        }
    }
}

// ---------------- Load staff for editing ----------------
if (isset($_GET['edit_id'])) {
    $editId = (int) $_GET['edit_id'];
    $stmt = $conn->prepare('SELECT * FROM staff WHERE staff_id = ?');
    $stmt->bind_param('i', $editId);
    $stmt->execute();
    $editStaff = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

$staffMembers = $conn->query('SELECT * FROM staff ORDER BY staff_id ASC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Staff | D4 Admin</title>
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
            <a href="services.php"><i class="fa-solid fa-scissors"></i> Services</a>
            <a href="staff.php" class="active"><i class="fa-solid fa-users"></i> Staff</a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <h1>Manage Staff</h1>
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

        <!-- Add / Edit Staff Form -->
        <div class="admin-panel">
            <div class="panel-header">
                <h3><?php echo $editStaff ? 'Edit Staff Member' : 'Add New Staff Member'; ?></h3>
            </div>
            <div class="inline-form-card">
                <form method="POST" action="staff.php">
                    <input type="hidden" name="action" value="<?php echo $editStaff ? 'edit' : 'add'; ?>">
                    <?php if ($editStaff): ?>
                        <input type="hidden" name="staff_id" value="<?php echo $editStaff['staff_id']; ?>">
                    <?php endif; ?>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Staff Name <span class="required">*</span></label>
                            <input type="text" name="staff_name" value="<?php echo htmlspecialchars($editStaff['staff_name'] ?? ''); ?>" placeholder="e.g. Rahul Sharma" required>
                        </div>
                        <div class="form-group">
                            <label>Role</label>
                            <input type="text" name="role" value="<?php echo htmlspecialchars($editStaff['role'] ?? ''); ?>" placeholder="e.g. Senior Hair Stylist">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label>Mobile Number</label>
                            <input type="tel" name="mobile_number" maxlength="10" value="<?php echo htmlspecialchars($editStaff['mobile_number'] ?? ''); ?>" placeholder="10-digit mobile number">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status">
                                <option value="active" <?php echo (isset($editStaff['status']) && $editStaff['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                <option value="inactive" <?php echo (isset($editStaff['status']) && $editStaff['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn"><?php echo $editStaff ? 'Update Staff' : 'Add Staff'; ?></button>
                        <?php if ($editStaff): ?>
                            <a href="staff.php" class="btn btn-reset" style="text-align:center;">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Staff List -->
        <div class="admin-panel">
            <div class="panel-header">
                <h3>All Staff Members</h3>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($staffMembers->num_rows > 0): ?>
                            <?php while ($st = $staffMembers->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $st['staff_id']; ?></td>
                                <td><?php echo htmlspecialchars($st['staff_name']); ?></td>
                                <td><?php echo htmlspecialchars($st['role']); ?></td>
                                <td><?php echo htmlspecialchars($st['mobile_number'] ?: '-'); ?></td>
                                <td><span class="status-badge status-<?php echo $st['status'] === 'active' ? 'confirmed' : 'cancelled'; ?>"><?php echo ucfirst($st['status']); ?></span></td>
                                <td>
                                    <div class="action-btns">
                                        <a href="staff.php?edit_id=<?php echo $st['staff_id']; ?>" class="icon-btn edit" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                        <a href="staff.php?delete_id=<?php echo $st['staff_id']; ?>" class="icon-btn delete" title="Delete" onclick="return confirm('Delete this staff member? This cannot be undone.');"><i class="fa-solid fa-trash"></i></a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:30px;">No staff members added yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>
