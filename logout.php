<?php
require_once __DIR__ . '/database/database.php';
session_destroy();
header("Location: login.php");
exit;
?>
