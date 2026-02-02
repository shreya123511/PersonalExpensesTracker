<?php
/**
 * SIGN OUT PAGE
 * This page clears the user's session and sends them back to the login page.
 */

// Start the session to clear it
session_start();

// Destroy all session data
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
?>