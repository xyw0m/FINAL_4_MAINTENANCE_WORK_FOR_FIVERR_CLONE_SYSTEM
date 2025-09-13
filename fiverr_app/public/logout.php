<?php
// File: public/logout.php
// Destroys the session and logs the user out.

session_start();
session_unset();
session_destroy();
header('Location: index.php');
exit;
?>
