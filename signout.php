<?php
// File: signout.php - Sign out / logout script
session_start();

// Destroy all session data
session_destroy();

// Redirect to home page with a cute message
header("Location: index.php?signout=success");
exit();
?>