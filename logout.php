<?php
require_once 'includes/auth.php';

// Perform logout
logoutUser();

// Redirect to home page
header('Location: index.php?logged_out=1');
exit();
?>
