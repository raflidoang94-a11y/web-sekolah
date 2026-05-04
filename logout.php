<?php
/**
 * Logout - MTS Anwarul Hidayah
 */

session_start();

// Destroy session
session_destroy();

// Redirect to login
header('Location: login.php');
exit;
?>
