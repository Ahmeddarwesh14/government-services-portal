<?php
require __DIR__ . '/../includes/config.php';

$allowed = ['ar', 'en', 'ku'];
if (isset($_POST['lang']) && in_array($_POST['lang'], $allowed)) {
    $_SESSION['lang'] = $_POST['lang'];
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
