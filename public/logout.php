<?php
// Sign out user

// Start the session to clear it
session_start();

// Destroy all session data
session_destroy();

// Redirect
header("Location: login.php");
exit;
?>