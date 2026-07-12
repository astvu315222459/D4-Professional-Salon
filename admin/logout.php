<?php
/**
 * File: admin/logout.php
 * Description: Destroys the admin session and redirects to the login page.
 */
session_start();
$_SESSION = [];
session_destroy();
header('Location: login.php');
exit;
