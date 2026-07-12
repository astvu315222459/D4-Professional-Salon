<?php
/**
 * File: admin/bookings.php
 * Description: Admin can view all bookings, search by name/mobile/service,
 *              update booking status, and cancel bookings.
 */
session_start();
require_once '../database/connection.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$message = '';

// ---------------- Update Booking Status ----------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $bookingId = (int) $_POST['booking_id'];
    $newStatus = $_POST['status'];
    $allowedStatus = ['Pending', 'Confirmed', 'Completed', 'Cancelled'];

    if (in_array($newStatus, $allowedStatus, true)) {
        $stmt = $conn->prepare('UPDATE bookings SET status = ? WHERE booking_id = ?');
        $stmt->bind_param('si', $newStatus, $bookingId);
        $stmt->execute();
        $stmt->close();
        $message = 'Booking #' . $bookingId . ' status updated to ' . $newStatus . '.';
    }
}

// ---------------- Cancel (Delete) Booking ----------------
if (isset($_GET['cancel_id'])) {
    $bookingId = (int) $_GET['cancel_id'];
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE booking_id = ?");
    $stmt->bind_param('i', $bookingId);
    $stmt->execute();
    $stmt->close();
    $message = 'Booking #' . $bookingId . ' has been cancelled.';
}

// ---------------- Search ----------------
$search = trim($_GET['search'] ?? '');

$query = "SELECT b.booking_id, c.full_name, c.mobile_number, s.service_name,
                  st.staff_name, b.booking_date, b.booking_time, b.status
           FROM bookings b
           JOIN customers c ON b.customer_id = c.customer_id
           JOIN services s  ON b.service_id  = s.service_id
           JOIN staff st    ON b.staff_id    = st.staff_id";

if ($search !== '') {
    $query .= " WHERE c.full_name LIKE ? OR c.mobile_number LIKE ? OR s.service_name LIKE ?";
    $stmt = $conn->prepare($query . " ORDER BY b.created_at DESC");
    $likeTerm = '%' . $search . '%';
    $stmt->bind_param('sss', $likeTerm, $likeTerm, $likeTerm);
    $stmt->execute();
    $bookings = $stmt->get_result();
} else {
    $bookings = $conn->query($query . " ORDER BY b.created_at DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Bookings | D4 Admin</title>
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
            <a href="bookings.php" class="active"><i class="fa-solid fa-calendar-check"></i> Bookings</a>
            <a href="services.php"><i class="fa-solid fa-scissors"></i> Services</a>
            <a href="staff.php"><i class="fa-solid fa-users"></i> Staff</a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <h1>Manage Bookings</h1>
            <form method="GET" action="bookings.php" class="admin-search">
                <input type="text" name="search" placeholder="Search by name, mobile or service..." value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-small"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <div class="admin-panel">
            <div class="panel-header">
                <h3>All Bookings</h3>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Mobile</th>
                            <th>Service</th>
                            <th>Staff</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($bookings && $bookings->num_rows > 0): ?>
                            <?php while ($b = $bookings->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $b['booking_id']; ?></td>
                                <td><?php echo htmlspecialchars($b['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($b['mobile_number']); ?></td>
                                <td><?php echo htmlspecialchars($b['service_name']); ?></td>
                                <td><?php echo htmlspecialchars($b['staff_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($b['booking_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($b['booking_time'])); ?></td>
                                <td>
                                    <form method="POST" action="bookings.php" style="display:flex; gap:6px;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="booking_id" value="<?php echo $b['booking_id']; ?>">
                                        <select name="status" class="status-select" onchange="this.form.submit()">
                                            <option value="Pending" <?php echo $b['status'] === 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Confirmed" <?php echo $b['status'] === 'Confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                            <option value="Completed" <?php echo $b['status'] === 'Completed' ? 'selected' : ''; ?>>Completed</option>
                                            <option value="Cancelled" <?php echo $b['status'] === 'Cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <div class="action-btns">
                                        <a href="bookings.php?cancel_id=<?php echo $b['booking_id']; ?>" class="icon-btn delete" title="Cancel Booking" onclick="return confirm('Cancel this booking?');">
                                            <i class="fa-solid fa-ban"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="9" style="text-align:center; padding:30px;">No bookings found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

</body>
</html>
