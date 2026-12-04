<?php
require_once __DIR__ . '/includes/config.php';
unset($_SESSION['user']);
header('Location: index.php');
exit;
