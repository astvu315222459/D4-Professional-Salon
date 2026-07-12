<?php
/**
 * File: my-bookings.php
 * Description: Lets a customer look up their bookings by entering the
 *              mobile number used at the time of booking.
 */
require_once 'database/connection.php';

$pageTitle   = 'My Bookings | D4 Professional Unisex Salon';
$basePath    = '';
$currentPage = 'my-bookings';

$bookings = [];
$searched = false;
$mobileNumber = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mobile_number'])) {
    $searched = true;
    $mobileNumber = trim($_POST['mobile_number']);

    if (preg_match('/^[6-9]\d{9}$/', $mobileNumber)) {
        $query = "SELECT b.booking_id, c.full_name, c.mobile_number, s.service_name,
                          st.staff_name, b.booking_date, b.booking_time, b.status
                   FROM bookings b
                   JOIN customers c ON b.customer_id = c.customer_id
                   JOIN services s  ON b.service_id  = s.service_id
                   JOIN staff st    ON b.staff_id    = st.staff_id
                   WHERE c.mobile_number = ?
                   ORDER BY b.booking_date DESC, b.booking_time DESC";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s', $mobileNumber);
        $stmt->execute();
        $result = $stmt->get_result();
        while ($row = $result->fetch_assoc()) {
            $bookings[] = $row;
        }
        $stmt->close();
    }
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<link rel="stylesheet" href="<?php echo $basePath; ?>css/booking.css">

<section class="page-banner">
    <h1>My Bookings</h1>
    <p>Home / My Bookings</p>
</section>

<section class="mybookings-section">
    <div class="container">

        <form method="POST" action="my-bookings.php" class="search-box fade-up">
            <input type="tel" name="mobile_number" maxlength="10" placeholder="Enter your 10-digit mobile number" value="<?php echo htmlspecialchars($mobileNumber); ?>" required>
            <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
        </form>

        <?php if ($searched): ?>
            <?php if (!preg_match('/^[6-9]\d{9}$/', $mobileNumber)): ?>
                <div class="alert alert-error" style="max-width:500px; margin:0 auto 30px;">Please enter a valid 10-digit mobile number.</div>
            <?php elseif (empty($bookings)): ?>
                <div class="no-results fade-up">
                    <i class="fa-solid fa-calendar-xmark"></i>
                    <h3>No Bookings Found</h3>
                    <p>We couldn't find any appointments for this mobile number.</p>
                </div>
            <?php else: ?>
                <div class="table-wrap fade-up">
                    <table class="bookings-table">
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer Name</th>
                                <th>Mobile Number</th>
                                <th>Service</th>
                                <th>Staff</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($bookings as $b): ?>
                                <tr>
                                    <td>#<?php echo $b['booking_id']; ?></td>
                                    <td><?php echo htmlspecialchars($b['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($b['mobile_number']); ?></td>
                                    <td><?php echo htmlspecialchars($b['service_name']); ?></td>
                                    <td><?php echo htmlspecialchars($b['staff_name']); ?></td>
                                    <td><?php echo date('d M Y', strtotime($b['booking_date'])); ?></td>
                                    <td><?php echo date('h:i A', strtotime($b['booking_time'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo strtolower($b['status']); ?>">
                                            <?php echo htmlspecialchars($b['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-results fade-up">
                <i class="fa-solid fa-calendar-days"></i>
                <h3>Track Your Appointments</h3>
                <p>Enter your mobile number above to view your booking history.</p>
            </div>
        <?php endif; ?>

    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
