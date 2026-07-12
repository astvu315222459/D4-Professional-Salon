-- =====================================================================
-- D4 PROFESSIONAL UNISEX SALON - DATABASE SCHEMA
-- File: database/salon.sql
-- Description: Complete database structure for the Appointment Booking
--              System. Import this file into phpMyAdmin / MySQL to
--              create the database, tables, relationships and demo data.
-- =====================================================================

-- ---------------------------------------------------------------------
-- 1. CREATE DATABASE
-- ---------------------------------------------------------------------
CREATE DATABASE IF NOT EXISTS d4_salon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE d4_salon;

-- ---------------------------------------------------------------------
-- 2. TABLE: admin
-- Stores login credentials for the salon administrator(s).
-- ---------------------------------------------------------------------
CREATE TABLE admin (
    admin_id     INT AUTO_INCREMENT PRIMARY KEY,
    username     VARCHAR(50) NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,   -- stored as a hashed password
    full_name    VARCHAR(100) DEFAULT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default admin login -> username: admin | password: admin123
-- (password below is a bcrypt hash of "admin123")
INSERT INTO admin (username, password, full_name) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Salon Administrator');

-- ---------------------------------------------------------------------
-- 3. TABLE: customers
-- Stores customer details captured during booking.
-- ---------------------------------------------------------------------
CREATE TABLE customers (
    customer_id   INT AUTO_INCREMENT PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    mobile_number VARCHAR(15) NOT NULL,
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_mobile (mobile_number)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 4. TABLE: services
-- Stores all salon services offered.
-- ---------------------------------------------------------------------
CREATE TABLE services (
    service_id    INT AUTO_INCREMENT PRIMARY KEY,
    service_name  VARCHAR(100) NOT NULL,
    price         DECIMAL(10,2) NOT NULL,
    duration_mins INT NOT NULL,               -- duration in minutes
    description   VARCHAR(255) DEFAULT NULL,
    status        ENUM('active','inactive') DEFAULT 'active',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO services (service_name, price, duration_mins, description) VALUES
('Keratin Treatment',        2500.00, 120, 'Smoothing keratin treatment for frizz-free hair'),
('Curly Hair Styling',       800.00,  45,  'Professional styling for curly hair'),
('Beard Trim',               150.00,  20,  'Precision beard shaping and trimming'),
('Shaving',                  120.00,  20,  'Classic clean shave'),
('Children''s Cut',          250.00,  30,  'Haircut specially for kids'),
('Haircut',                  300.00,  30,  'Classic professional haircut'),
('Hair Colouring',           1500.00, 90,  'Full hair colour application'),
('Blow Dry',                 400.00,  30,  'Smooth blow dry finish'),
('Hair Highlighting',        1800.00, 100, 'Highlights for a dimensional look'),
('Hair Treatments',          1200.00, 60,  'Nourishing hair spa treatment'),
('Online Hair Salon Booking',0.00,    5,   'Book your slot online instantly'),
('Fringe Trim',              100.00,  15,  'Quick fringe/bangs trim'),
('Massage',                  700.00,  45,  'Relaxing head & shoulder massage'),
('Twist Braids',             1000.00, 90,  'Stylish twist braid styling'),
('Shampoo & Conditioning',   250.00,  20,  'Deep cleanse shampoo and conditioning'),
('Hair Straightening',       2000.00, 120, 'Long-lasting hair straightening'),
('Hairstyling',              500.00,  40,  'Event and occasion hairstyling');

-- ---------------------------------------------------------------------
-- 5. TABLE: staff
-- Stores salon staff / stylist details.
-- ---------------------------------------------------------------------
CREATE TABLE staff (
    staff_id     INT AUTO_INCREMENT PRIMARY KEY,
    staff_name   VARCHAR(100) NOT NULL,
    role         VARCHAR(100) DEFAULT 'Hair Stylist',
    mobile_number VARCHAR(15) DEFAULT NULL,
    status       ENUM('active','inactive') DEFAULT 'active',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO staff (staff_name, role, mobile_number) VALUES
('Rahul Sharma',  'Senior Hair Stylist', '9876543210'),
('Priya Verma',   'Hair Colour Expert',  '9876543211'),
('Amit Khan',     'Beard & Shave Specialist', '9876543212'),
('Sneha Reddy',   'Hairstylist',         '9876543213'),
('Karan Mehta',   'Massage Therapist',   '9876543214');

-- ---------------------------------------------------------------------
-- 6. TABLE: bookings
-- Stores appointment bookings. Linked to customers, services and staff.
-- ---------------------------------------------------------------------
CREATE TABLE bookings (
    booking_id      INT AUTO_INCREMENT PRIMARY KEY,
    customer_id     INT NOT NULL,
    service_id      INT NOT NULL,
    staff_id        INT NOT NULL,
    booking_date    DATE NOT NULL,
    booking_time    TIME NOT NULL,
    special_notes   VARCHAR(500) DEFAULT NULL,
    status          ENUM('Pending','Confirmed','Completed','Cancelled') DEFAULT 'Pending',
    created_at      TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_booking_customer FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id) ON DELETE CASCADE,

    CONSTRAINT fk_booking_service FOREIGN KEY (service_id)
        REFERENCES services(service_id) ON DELETE CASCADE,

    CONSTRAINT fk_booking_staff FOREIGN KEY (staff_id)
        REFERENCES staff(staff_id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- 7. SAMPLE BOOKING (for testing "My Bookings" page)
-- ---------------------------------------------------------------------
INSERT INTO customers (full_name, mobile_number) VALUES ('Demo Customer', '9999999999');

INSERT INTO bookings (customer_id, service_id, staff_id, booking_date, booking_time, special_notes, status)
VALUES (1, 6, 1, CURDATE(), '11:00:00', 'Please use organic products if possible', 'Pending');

-- =====================================================================
-- END OF FILE
-- =====================================================================
