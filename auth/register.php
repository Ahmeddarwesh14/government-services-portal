<?php
require __DIR__ . '/../includes/config.php';

$errors = [];
$dir    = ($_SESSION['lang'] === 'ar' || $_SESSION['lang'] === 'ku') ? 'rtl' : 'ltr';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = clean($_POST['full_name'] ?? '');
    $email     = clean($_POST['email']     ?? '');
    $password  = $_POST['password']        ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';
    $phone     = clean($_POST['phone']     ?? '');

    if ($full_name === '') {
        $errors[] = $lang['full name required'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = $lang['invalid email address'];
    }

    if (strlen($password) < 8) {
        $errors[] = $lang['the password must be at least 8 characters long'];
    }

    if ($password !== $confirm) {
        $errors[] = $lang['passwords do not match'];
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = $lang['username or email address already in use'];
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO users (full_name, email, password, phone, role)
            VALUES (?, ?, ?, ?, 'citizen')
        ");
        $stmt->execute([
            $full_name,
            $email,
            password_hash($password, PASSWORD_DEFAULT),
            $phone,
        ]);

        $_SESSION['user_id']   = $pdo->lastInsertId();
        $_SESSION['full_name'] = $full_name;
        $_SESSION['user_role'] = 'citizen';

        header('Location: ' . SITE_URL . 'citizen/dashboard.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $_SESSION['lang'] ?>" dir="<?= $dir ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['register'] ?> — <?= $lang['Government Services Portal'] ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>css/style.css">
</head>
<body class="auth-pg">

<div class="auth-box">
    <h2><?= $lang['Government Services Portal'] ?></h2>
    <h3><?= $lang['register'] ?></h3>
    <p><?= $lang['Create your account to access government services'] ?></p>

    <?php if (!empty($errors)): ?>
        <ul class="err">
            <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post">
        <label><?= $lang['full name'] ?> <span class="req">*</span></label>
        <input type="text" name="full_name"
               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>" required>

        <label><?= $lang['email'] ?> <span class="req">*</span></label>
        <input type="email" name="email"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

        <label><?= $lang['phone'] ?> (<?= $lang['optional'] ?>)</label>
        <input type="text" name="phone"
               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">

        <label><?= $lang['password'] ?> <span class="req">*</span></label>
        <input type="password" name="password" required autocomplete="new-password">
        <small><?= $lang['the password must be at least 8 characters long'] ?></small>

        <label><?= $lang['confirm password'] ?> <span class="req">*</span></label>
        <input type="password" name="confirm_password" required autocomplete="new-password">

        <button type="submit" class="btn"><?= $lang['register'] ?></button>
    </form>

    <p><?= $lang['Do you have an account?'] ?>
       <a href="<?= SITE_URL ?>auth/login.php"><?= $lang['login'] ?></a></p>
    <a href="<?= SITE_URL ?>index.php" class="bk-home"><?= $lang['Return to homepage'] ?></a>
</div>

</body>
</html>
