<?php
/**
 * Main Index Page
 * Entry point for the Personal Expense Tracker application
 */

require_once 'config/database.php';
require_once 'includes/functions.php';
require_once 'includes/session.php';

// Check if user is logged in
if (is_logged_in()) {
    // Redirect to dashboard if logged in
    header('Location: pages/dashboard.php');
    exit();
} else {
    // Redirect to login page if not logged in
    header('Location: pages/login.php');
    exit();
}
?>
