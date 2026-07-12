<?php
/**
 * File: includes/header.php
 * Description: Common HTML head + opening body markup shared by every
 *              public-facing page. Starts the session so pages like
 *              my-bookings.php / booking.php can use it if needed.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// $pageTitle can be set in each page BEFORE including this header
if (!isset($pageTitle)) {
    $pageTitle = 'D4 Professional Unisex Salon';
}

// $cssPath allows pages in sub-folders (like admin/) to fix relative paths
if (!isset($basePath)) {
    $basePath = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($pageTitle); ?></title>
<meta name="description" content="D4 Professional Unisex Salon - Premium Hair & Beauty Services. Book your appointment online.">

<!-- Google Font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<!-- Main Stylesheet -->
<link rel="stylesheet" href="<?php echo $basePath; ?>css/style.css">
</head>
<body>
