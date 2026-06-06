<?php
$lang_code= $_SESSION['lang'];
$dir = ($lang_code === 'ar' || $lang_code=== 'ku') ? 'rtl' : 'ltr';
?>
<!DOCTYPE html>
<html lang="<?= $lang_code?>" dir="<?= $dir ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $lang['site name'] ?></title>
    <link rel="stylesheet" href="<?= SITE_URL ?>css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="hdr">
  <div class="wrap">
    <div class="hdr-cnt">

      <div class="logo">
        <div class="logo-txt">
            <h1><?= $lang['Government Services Portal'] ?></h1>
            <p><?= $lang['site name'] ?></p>
        </div>
      </div>

      <form action="<?= SITE_URL ?>includes/language.php" method="post">
        <select name="lang" onchange="this.form.submit()" class="lang-sel">
            <option value="ar" <?= $lang_code === 'ar' ? 'selected' : '' ?>>العربية</option>
            <option value="en" <?= $lang_code === 'en' ? 'selected' : '' ?>>English</option>
            <option value="ku" <?= $lang_code === 'ku' ? 'selected' : '' ?>>كوردى</option>
        </select>
      </form>

      <div class="usr-info">
        <?php if (isset($_SESSION['user_id'])): ?>
          <div class="usr-wel">
            <i class="fas fa-user-circle"></i>
            <span><?= $lang['welcome'] ?>, <?= htmlspecialchars($_SESSION['full_name']) ?></span>
            <div class="usr-drp">
              <?php if ($_SESSION['user_role'] === 'citizen'): ?>
                <a href="<?= SITE_URL ?>citizen/my_requests.php">
                    <i class="fas fa-file-alt"></i> <?= $lang['my_requests'] ?>
                </a>
              <?php elseif ($_SESSION['user_role'] === 'staff'): ?>
                <a href="<?= SITE_URL ?>staff/dashboard.php">
                    <i class="fas fa-tasks"></i> <?= $lang['staff dashboard'] ?>
                </a>
              <?php elseif ($_SESSION['user_role'] === 'admin'): ?>
                <a href="<?= SITE_URL ?>admin/dashboard.php">
                    <i class="fas fa-cog"></i> <?= $lang['dashboard'] ?>
                </a>
              <?php endif; ?>
              <a href="<?= SITE_URL ?>auth/logout.php">
                  <i class="fas fa-sign-out-alt"></i> <?= $lang['logout'] ?>
              </a>
            </div>
          </div>
        <?php else: ?>
          <div class="auth-btns">
            <a href="<?= SITE_URL ?>auth/login.php"    class="btn btn-out"><?= $lang['login'] ?></a>
            <a href="<?= SITE_URL ?>auth/register.php" class="btn-pri"><?= $lang['register'] ?></a>
          </div>
        <?php endif; ?>
      </div>

    </div>
  </div>
</header>
