<?php
session_start();
require 'db_connect.php';
require 'activity_logger.php';

if (isset($_SESSION['username'])) {
    logActivity($pdo, $_SESSION['username'], 'READ', "User logged out of the system session.");
}

session_unset();
session_destroy();

header("Location: login.php");
exit();
?>