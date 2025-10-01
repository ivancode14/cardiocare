<?php
require_once __DIR__ . '/includes/config.php';
unset($_SESSION['usuario']);
session_destroy();
header('Location: /index.php');
exit;
?>