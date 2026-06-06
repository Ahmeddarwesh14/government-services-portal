<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireCitizen();

$uid = $_SESSION['user_id'];

$total    = $pdo->prepare("SELECT COUNT(*) FROM service_requests WHERE user_id=?");
$total->execute([$uid]);
$total = $total->fetchColumn();

$pending  = $pdo->prepare("SELECT COUNT(*) FROM service_requests WHERE user_id=? AND status='pending'");
$pending->execute([$uid]);
$pending = $pending->fetchColumn();

$approved = $pdo->prepare("SELECT COUNT(*) FROM service_requests WHERE user_id=? AND status='approved'");
$approved->execute([$uid]);
$approved = $approved->fetchColumn();

$rejected = $pdo->prepare("SELECT COUNT(*) FROM service_requests WHERE user_id=? AND status='rejected'");
$rejected->execute([$uid]);
$rejected = $rejected->fetchColumn();

// رسالة نجاح بعد التقديم
$msg = $_GET['msg'] ?? '';

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/nav.php';
?>

<div class="wrap cit-dash">
<h2><?= $lang['dashboard'] ?></h2>

<?php if ($msg === 'success'): ?>
    <div class="ok"><?= $lang['saved successfully'] ?></div>
<?php endif; ?>

<br>
<a href="<?= SITE_URL ?>services.php" class="btn-pri"><?= $lang['apply new service'] ?></a>
<br><br>

<div class="stats">
    <div class="stat">
        <a href="<?= SITE_URL ?>citizen/my_requests.php?status=all">
            <h3><?= $total ?></h3>
            <p><?= $lang['total requests'] ?></p>
        </a>
    </div>
    <div class="stat">
        <a href="<?= SITE_URL ?>citizen/my_requests.php?status=pending">
            <h3><?= $pending ?></h3>
            <p><?= $lang['pending'] ?></p>
        </a>
    </div>
    <div class="stat">
        <a href="<?= SITE_URL ?>citizen/my_requests.php?status=approved">
            <h3><?= $approved ?></h3>
            <p><?= $lang['approved'] ?></p>
        </a>
    </div>
    <div class="stat">
        <a href="<?= SITE_URL ?>citizen/my_requests.php?status=rejected">
            <h3><?= $rejected ?></h3>
            <p><?= $lang['rejected'] ?></p>
        </a>
    </div>
</div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
