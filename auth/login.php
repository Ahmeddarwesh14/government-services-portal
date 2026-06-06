<?php
require __DIR__ . '/../includes/config.php';

$error = '';
$dir   = ($_SESSION['lang'] === 'ar') ? 'rtl' : 'ltr';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['username'] ?? '');
    $pass  = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, full_name, role, password FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {

        $_SESSION['user_id']   = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header('Location: ' . SITE_URL . 'admin/dashboard.php');
        } elseif ($user['role'] === 'staff') {
            header('Location: ' . SITE_URL . 'staff/dashboard.php');
        } else {
            header('Location: ' . SITE_URL . 'citizen/dashboard.php');
        }
        exit;

    } else {
        $error = $lang['Incorrect username or password'];
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>" dir="<?= $dir ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['login'] ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>css/style.css">
</head>
<body class="auth-pg">

<div class="auth-box">
    <h2><?= $lang['login'] ?></h2>

    <?php if ($error): ?>
        <p class="err"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post">
        <input type="text" name="username"
               placeholder="<?= $lang['Username or email'] ?>" required>

        <input type="password" name="password"
               placeholder="<?= $lang['password'] ?>" required>

        <button type="submit" class="btn"><?= $lang['login'] ?></button>
    </form>

    <a href="<?= SITE_URL ?>index.php"><?= $lang['Return to homepage'] ?></a>
</div>

</body>
</html>
