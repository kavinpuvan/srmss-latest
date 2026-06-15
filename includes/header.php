<?php
// Start session if not already active
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Get the current page filename
$current_page = basename($_SERVER['PHP_SELF']);

// Define page titles
$titles = [
    'login.php' => 'Login - SRMSS',
    'dashboard.php' => 'Dashboard - Smart Route Management & Scheduling System',
    'routes.php' => 'Route Management - SRMSS',
    'schedules.php' => 'Schedule Management - SRMSS',
    'buses.php' => 'Bus Management - SRMSS',
    'drivers.php' => 'Driver Management - SRMSS',
    'fuel_logs.php' => 'Fuel Logging - SRMSS',
    'maintenance.php' => 'Maintenance Log - SRMSS',
    'reports.php' => 'System Reports - SRMSS'
];

$page_title = isset($titles[$current_page]) ? $titles[$current_page] : 'SRMSS';

// Authentication Guard:
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    if ($current_page !== 'login.php') {
        header("Location: login.php");
        exit;
    }
} else {
    if ($current_page === 'login.php') {
        header("Location: dashboard.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Overrides -->
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="<?php echo ($current_page === 'login.php') ? 'bg-light' : 'bg-light'; ?>">
<?php if ($current_page !== 'login.php'): ?>
<div class="container-fluid p-0">
    <div class="row g-0">
<?php endif; ?>
