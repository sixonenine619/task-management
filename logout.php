<?php
// Ensure no output is sent before session handling
session_start();

// Check if a session exists before trying to destroy it
if (session_id()) {
    session_unset(); // Unset session variables
    session_destroy(); // Destroy the session
}

// Redirect to login page
header("Location: index.php");
exit(); // Ensure no further code is executed
?>
