<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

$services_count = $pdo->query("SELECT COUNT(*) FROM services WHERE is_active=1")->fetchColumn();
$news_count     = $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn();
$ann_count      = $pdo->query("SELECT COUNT(*) FROM announcements")->fetchColumn();
$users_count    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='citizen'")->fetchColumn();
$total_req      = $pdo->query("SELECT COUNT(*) FROM service_requests")->fetchColumn();
$pending_req    = $pdo->query("SELECT COUNT(*) FROM service_requests WHERE status='pending'")->fetchColumn();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">
    <h1><?= $lang['dashboard'] ?></h1>
    <p><?= $lang['welcome'] ?>, <strong><?= htmlspecialchars($_SESSION['full_name']) ?></strong> — <?= $lang['you can manage the site from here'] ?></p>


    <div class="stats">
        <div class="stat">
            <span><?= $services_count ?></span>
            <p><?= $lang['services'] ?></p>
            <a href="services.php"><?= $lang['view all'] ?></a>
        </div>
        <div class="stat">
            <span><?= $total_req ?></span>
            <p><?= $lang['applications'] ?></p>
            <a href="review.php"><?= $lang['view all'] ?></a>
        </div>
        <div class="stat">
            <span><?= $users_count ?></span>
            <p><?= $lang['users'] ?></p>
            <a href="users.php"><?= $lang['view all'] ?></a>
        </div>
        <div class="stat">
            <span><?= $news_count ?></span>
            <p><?= $lang['news'] ?></p>
            <a href="news.php"><?= $lang['view all'] ?></a>
        </div>
        <div class="stat">
            <span><?= $ann_count ?></span>
            <p><?= $lang['announcements'] ?></p>
            <a href="announcements.php"><?= $lang['view all'] ?></a>
        </div>
    </div>


    <h3><?= $lang['quick tools'] ?></h3>
    <div>
        <a class="btn-pri" href="add-service.php"><?= $lang['add service'] ?></a>
        <a class="btn btn-out" href="add-service-fields.php"><?= $lang['add service field'] ?></a>
        <a class="btn btn-out" href="add-news.php"><?= $lang['add news'] ?></a>
        <a class="btn btn-out" href="add-announcement.php"><?= $lang['add an ad'] ?></a>
        <a class="btn btn-out" href="review.php"><?= $lang['applications'] ?></a>
        <a class="btn btn-out" href="users.php"><?= $lang['users'] ?></a>
    </div>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
