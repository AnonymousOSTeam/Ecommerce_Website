<?php

// Start up the session
session_start();

// Destroy all sessions
session_destroy();

// Redirect to login page
header("Location: login.html");
exit;
?>