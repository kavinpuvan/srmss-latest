<?php
// Include configurations and classes
require_once "../config/db.php";
require_once "../classes/User.php";

// Initialize database
$database = new Database();
$db = $database->getConnection();

// Instantiate User object
$userObj = new User($db);

// Log out user
$userObj->logout();

// Redirect to login page with a logged out notification
header("Location: login.php?msg=logged_out");
exit;
?>
