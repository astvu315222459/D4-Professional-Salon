/**
 * File: js/booking.js
 * Description: Small UX helpers for the booking form - restricts the
 *              date picker to today/future dates only.
 */

document.addEventListener('DOMContentLoaded', function () {
    var dateInput = document.getElementById('booking_date');
    if (dateInput) {
        var today = new Date();
        var yyyy = today.getFullYear();
        var mm = String(today.getMonth() + 1).padStart(2, '0');
        var dd = String(today.getDate()).padStart(2, '0');
        var todayStr = yyyy + '-' + mm + '-' + dd;

        // Prevent selecting a date in the past
        dateInput.setAttribute('min', todayStr);
    }

    // Optional: live character counter for special notes
    var notes = document.getElementById('special_notes');
    var counter = document.getElementById('notesCounter');
    if (notes && counter) {
        var maxLen = 500;
        notes.addEventListener('input', function () {
            counter.textContent = notes.value.length + ' / ' + maxLen;
        });
    }
});
