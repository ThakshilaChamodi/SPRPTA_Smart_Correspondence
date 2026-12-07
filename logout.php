<?php
require_once 'config.php';
if (isset($_SESSION['user'])) {
    require_once 'functions.php';
    log_activity($pdo, 'Logout', 'Signed out');
}
session_destroy();
header('Location: index.php');
exit;
?>