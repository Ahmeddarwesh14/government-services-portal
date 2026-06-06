<?php
// ── Error reporting: set to 0 in production, E_ALL in development ──
error_reporting(0);
ini_set('display_errors', '0');

session_start();

define('SITE_NAME', 'Government Services Portal');
define('SITE_URL',  'http://localhost/Government Services Portal/');

$db_host = 'localhost';
$db_name = 'Government_Services_Portal';
$db_user = 'root';
$db_pass = '';

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'ar';
}

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed");
}


function clean($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
    

function allowed_file($filename) {
    $allowed = ['jpg', 'jpeg', 'png', 'pdf', 'doc', 'docx'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    return in_array($ext, $allowed);
}

require __DIR__ . '/../languages/' . $_SESSION['lang'] . '.php';
?>
