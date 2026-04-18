<?php
$page_title = "Logout";
require_once '../includes/header.php';

session_destroy();
header("Location: " . BASE_URL);
exit();
?>
