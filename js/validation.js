/**
 * File: js/validation.js
 * Description: Client-side validation for the Appointment Booking form.
 *              Provides instant feedback before the form is submitted
 *              to booking.php. Server-side validation still applies.
 */

function validateBookingForm() {
    var isValid = true;

    // Helper to show/hide error state for a given field
    function setError(fieldId, show) {
        var group = document.getElementById(fieldId).closest('.form-group');
        if (show) {
            group.classList.add('error');
            isValid = false;
        } else {
            group.classList.remove('error');
        }
    }

    // ---------------- Customer Name ----------------
    var name = document.getElementById('customer_name').value.trim();
    setError('customer_name', name.length < 3);

    // ---------------- Mobile Number (10 digit) ----------------
    var mobile = document.getElementById('mobile_number').value.trim();
    var mobilePattern = /^[6-9]\d{9}$/;
    setError('mobile_number', !mobilePattern.test(mobile));

    // ---------------- Select Service ----------------
    var service = document.getElementById('service_id').value;
    setError('service_id', service === '');

    // ---------------- Select Staff ----------------
    var staff = document.getElementById('staff_id').value;
    setError('staff_id', staff === '');

    // ---------------- Select Date ----------------
    var dateVal = document.getElementById('booking_date').value;
    var todayStr = new Date().toISOString().split('T')[0];
    setError('booking_date', dateVal === '' || dateVal < todayStr);

    // ---------------- Select Time Slot ----------------
    var timeVal = document.getElementById('booking_time').value;
    setError('booking_time', timeVal === '');

    return isValid;
}

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('bookingForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        if (!validateBookingForm()) {
            e.preventDefault();
            // Scroll to the first visible error
            var firstError = document.querySelector('.form-group.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });

    // Remove error highlight as soon as the user starts correcting a field
    var fields = form.querySelectorAll('input, select, textarea');
    fields.forEach(function (field) {
        field.addEventListener('input', function () {
            field.closest('.form-group').classList.remove('error');
        });
        field.addEventListener('change', function () {
            field.closest('.form-group').classList.remove('error');
        });
    });
});
