<?php
/**
 * File: admin/dashboard.php
 * Description: Admin dashboard overview - shows quick stats for
 *              bookings, services, and staff.
 */
session_start();
require_once '../database/connection.php';

// Protect this page - only logged in admins can view it
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

// ---------------- Fetch Stats ----------------
$totalBookings   = $conn->query("SELECT COUNT(*) AS cnt FROM bookings")->fetch_assoc()['cnt'];
$pendingBookings = $conn->query("SELECT COUNT(*) AS cnt FROM bookings WHERE status = 'Pending'")->fetch_assoc()['cnt'];
$totalServices   = $conn->query("SELECT COUNT(*) AS cnt FROM services")->fetch_assoc()['cnt'];
$totalStaff      = $conn->query("SELECT COUNT(*) AS cnt FROM staff")->fetch_assoc()['cnt'];

// Recent 5 bookings for a quick glance
$recentBookings = $conn->query(
    "SELECT b.booking_id, c.full_name, s.service_name, b.booking_date, b.booking_time, b.status
     FROM bookings b
     JOIN customers c ON b.customer_id = c.customer_id
     JOIN services s ON b.service_id = s.service_id
     ORDER BY b.created_at DESC LIMIT 5"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | D4 Professional Unisex Salon</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="../css/style.css">
<link rel="stylesheet" href="../css/admin.css">
</head>
<body class="admin-body">

<div class="admin-wrapper">

    <!-- ===================== SIDEBAR ===================== -->
    <aside class="admin-sidebar">
        <div class="sidebar-logo">
            <h2>D4 Admin</h2>
            <span>SALON MANAGEMENT</span>
        </div>
        <nav class="admin-nav">
            <a href="dashboard.php" class="active"><i class="fa-solid fa-gauge"></i> Dashboard</a>
            <a href="bookings.php"><i class="fa-solid fa-calendar-check"></i> Bookings</a>
            <a href="services.php"><i class="fa-solid fa-scissors"></i> Services</a>
            <a href="staff.php"><i class="fa-solid fa-users"></i> Staff</a>
        </nav>
        <div class="sidebar-footer">
            <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <!-- ===================== MAIN CONTENT ===================== -->
    <main class="admin-main">
        <div class="admin-topbar">
            <h1>Dashboard</h1>
            <p class="admin-welcome">Welcome back, <strong><?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?></strong></p>
        </div>

        <!-- Stat Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-calendar-check"></i></div>
                <div class="stat-info">
                    <h3><?php echo $totalBookings; ?></h3>
                    <p>Total Bookings</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-hourglass-half"></i></div>
                <div class="stat-info">
                    <h3><?php echo $pendingBookings; ?></h3>
                    <p>Pending Bookings</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-scissors"></i></div>
                <div class="stat-info">
                    <h3><?php echo $totalServices; ?></h3>
                    <p>Total Services</p>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fa-solid fa-users"></i></div>
                <div class="stat-info">
                    <h3><?php echo $totalStaff; ?></h3>
                    <p>Total Staff</p>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="admin-panel">
            <div class="panel-header">
                <h3>Recent Bookings</h3>
                <a href="bookings.php" class="btn btn-small">View All</a>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($recentBookings->num_rows > 0): ?>
                            <?php while ($row = $recentBookings->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['booking_id']; ?></td>
                                <td><?php echo htmlspecialchars($row['full_name']); ?></td>
                                <td><?php echo htmlspecialchars($row['service_name']); ?></td>
                                <td><?php echo date('d M Y', strtotime($row['booking_date'])); ?></td>
                                <td><?php echo date('h:i A', strtotime($row['booking_time'])); ?></td>
                                <td><span class="status-badge status-<?php echo strtolower($row['status']); ?>"><?php echo $row['status']; ?></span></td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="6" style="text-align:center; padding:30px;">No bookings yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

</body>
</html>
