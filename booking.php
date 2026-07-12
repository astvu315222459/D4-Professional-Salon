<?php
/**
 * File: booking.php
 * Description: Appointment Booking page. Displays the booking form,
 *              validates submitted data on the server, and stores the
 *              booking (with a linked customer record) into MySQL.
 */
require_once 'database/connection.php';

$pageTitle   = 'Book Appointment | D4 Professional Unisex Salon';
$basePath    = '';
$currentPage = 'booking';

$errors = [];
$successMessage = '';

// Pre-select a service if the user arrived via a "Book Now" button (?service_id=X)
$preSelectedService = isset($_GET['service_id']) ? (int) $_GET['service_id'] : 0;

// ---------------------------------------------------------------
// Handle Form Submission
// ---------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // ---- Collect & sanitize input ----
    $customerName = trim($_POST['customer_name'] ?? '');
    $mobileNumber = trim($_POST['mobile_number'] ?? '');
    $serviceId    = (int) ($_POST['service_id'] ?? 0);
    $staffId      = (int) ($_POST['staff_id'] ?? 0);
    $bookingDate  = trim($_POST['booking_date'] ?? '');
    $bookingTime  = trim($_POST['booking_time'] ?? '');
    $specialNotes = trim($_POST['special_notes'] ?? '');

    // ---- Server-side validation ----
    if (strlen($customerName) < 3) {
        $errors[] = 'Please enter a valid full name (at least 3 characters).';
    }
    if (!preg_match('/^[6-9]\d{9}$/', $mobileNumber)) {
        $errors[] = 'Please enter a valid 10-digit mobile number.';
    }
    if ($serviceId <= 0) {
        $errors[] = 'Please select a service.';
    }
    if ($staffId <= 0) {
        $errors[] = 'Please select a staff member.';
    }
    $today = date('Y-m-d');
    if ($bookingDate === '' || $bookingDate < $today) {
        $errors[] = 'Please select a valid date (today or a future date).';
    }
    if ($bookingTime === '') {
        $errors[] = 'Please select a time slot.';
    }
    if (strlen($specialNotes) > 500) {
        $errors[] = 'Special notes must be under 500 characters.';
    }

    // ---- If validation passes, save to database ----
    if (empty($errors)) {

        // 1. Find existing customer by mobile number, or create a new one
        $stmt = $conn->prepare('SELECT customer_id FROM customers WHERE mobile_number = ?');
        $stmt->bind_param('s', $mobileNumber);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $customerId = $result->fetch_assoc()['customer_id'];
            // Keep the name up to date in case it changed
            $update = $conn->prepare('UPDATE customers SET full_name = ? WHERE customer_id = ?');
            $update->bind_param('si', $customerName, $customerId);
            $update->execute();
            $update->close();
        } else {
            $insertCustomer = $conn->prepare('INSERT INTO customers (full_name, mobile_number) VALUES (?, ?)');
            $insertCustomer->bind_param('ss', $customerName, $mobileNumber);
            $insertCustomer->execute();
            $customerId = $insertCustomer->insert_id;
            $insertCustomer->close();
        }
        $stmt->close();

        // 2. Insert the booking record
        $insertBooking = $conn->prepare('INSERT INTO bookings (customer_id, service_id, staff_id, booking_date, booking_time, special_notes, status) VALUES (?, ?, ?, ?, ?, ?, "Pending")');
        $insertBooking->bind_param('iiisss', $customerId, $serviceId, $staffId, $bookingDate, $bookingTime, $specialNotes);

        if ($insertBooking->execute()) {
            $newBookingId = $insertBooking->insert_id;
            $successMessage = 'Your appointment has been booked successfully! Your Booking ID is #' . $newBookingId . '. We look forward to seeing you.';
            // Clear form values after success
            $customerName = $mobileNumber = $specialNotes = '';
            $serviceId = $staffId = 0;
            $bookingDate = $bookingTime = '';
        } else {
            $errors[] = 'Something went wrong while saving your booking. Please try again.';
        }
        $insertBooking->close();
    }
} else {
    // Defaults for GET request (first page load)
    $customerName = $mobileNumber = $specialNotes = '';
    $serviceId = $preSelectedService;
    $staffId = 0;
    $bookingDate = $bookingTime = '';
}

// ---------------------------------------------------------------
// Fetch dropdown data
// ---------------------------------------------------------------
$services = $conn->query("SELECT * FROM services WHERE status = 'active' ORDER BY service_name ASC");
$staffMembers = $conn->query("SELECT * FROM staff WHERE status = 'active' ORDER BY staff_name ASC");

// Generate time slots from 9:00 AM to 8:00 PM in 30-minute increments
$timeSlots = [];
$start = strtotime('09:00');
$end   = strtotime('20:00');
for ($t = $start; $t <= $end; $t += 1800) {
    $timeSlots[] = date('H:i', $t);
}

require_once 'includes/header.php';
require_once 'includes/navbar.php';
?>
<link rel="stylesheet" href="<?php echo $basePath; ?>css/booking.css">

<section class="page-banner">
    <h1>Book Appointment</h1>
    <p>Home / Booking</p>
</section>

<section class="booking-section">
    <div class="container">
        <div class="booking-card fade-up">
            <h2>Schedule Your Visit</h2>
            <p>Fill in the details below and our team will confirm your appointment shortly.</p>

            <?php if (!empty($successMessage)): ?>
                <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($successMessage); ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <ul style="margin: 8px 0 0 20px;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form id="bookingForm" method="POST" action="booking.php" novalidate>

                <div class="form-row">
                    <div class="form-group">
                        <label for="customer_name">Customer Name <span class="required">*</span></label>
                        <input type="text" id="customer_name" name="customer_name" placeholder="Enter your full name" value="<?php echo htmlspecialchars($customerName); ?>">
                        <span class="error-msg">Please enter a valid name (min. 3 characters).</span>
                    </div>

                    <div class="form-group">
                        <label for="mobile_number">Mobile Number <span class="required">*</span></label>
                        <input type="tel" id="mobile_number" name="mobile_number" maxlength="10" placeholder="10-digit mobile number" value="<?php echo htmlspecialchars($mobileNumber); ?>">
                        <span class="error-msg">Please enter a valid 10-digit mobile number.</span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="service_id">Select Service <span class="required">*</span></label>
                        <select id="service_id" name="service_id">
                            <option value="">-- Choose a service --</option>
                            <?php while ($s = $services->fetch_assoc()): ?>
                                <option value="<?php echo $s['service_id']; ?>" <?php echo ($serviceId == $s['service_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($s['service_name']); ?> (₹<?php echo number_format($s['price'], 0); ?> - <?php echo $s['duration_mins']; ?> min)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <span class="error-msg">Please select a service.</span>
                    </div>

                    <div class="form-group">
                        <label for="staff_id">Select Staff <span class="required">*</span></label>
                        <select id="staff_id" name="staff_id">
                            <option value="">-- Choose a stylist --</option>
                            <?php while ($st = $staffMembers->fetch_assoc()): ?>
                                <option value="<?php echo $st['staff_id']; ?>" <?php echo ($staffId == $st['staff_id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($st['staff_name']); ?> - <?php echo htmlspecialchars($st['role']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <span class="error-msg">Please select a staff member.</span>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="booking_date">Select Date <span class="required">*</span></label>
                        <input type="date" id="booking_date" name="booking_date" value="<?php echo htmlspecialchars($bookingDate); ?>">
                        <span class="error-msg">Please select today's date or a future date.</span>
                    </div>

                    <div class="form-group">
                        <label for="booking_time">Select Time Slot <span class="required">*</span></label>
                        <select id="booking_time" name="booking_time">
                            <option value="">-- Choose a time slot --</option>
                            <?php foreach ($timeSlots as $slot):
                                $label = date('h:i A', strtotime($slot));
                            ?>
                                <option value="<?php echo $slot; ?>" <?php echo ($bookingTime === $slot) ? 'selected' : ''; ?>><?php echo $label; ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error-msg">Please select a time slot.</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="special_notes">Special Notes (Optional)</label>
                    <textarea id="special_notes" name="special_notes" maxlength="500" placeholder="Any specific requests? (e.g. allergies, preferred style...)"><?php echo htmlspecialchars($specialNotes); ?></textarea>
                    <div id="notesCounter" style="text-align:right; font-size:12px; color:#999; margin-top:4px;">0 / 500</div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn" style="flex:1;">Book Appointment</button>
                    <button type="reset" class="btn btn-reset" style="flex:1;">Reset</button>
                </div>
            </form>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
<script src="<?php echo $basePath; ?>js/validation.js"></script>
<script src="<?php echo $basePath; ?>js/booking.js"></script>
