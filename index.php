<?php
require 'includes/config.php';

$lang_code = $_SESSION['lang'];

$services_count = $pdo->query("SELECT COUNT(*) FROM services WHERE is_active = 1")->fetchColumn();
$users_count    = $pdo->query("SELECT COUNT(*) FROM users WHERE role='citizen'")->fetchColumn();


$stmt = $pdo->prepare("
    SELECT s.id, t.name, t.description
    FROM services s
    JOIN service_translations t ON s.id = t.service_id
    WHERE s.is_active = 1 AND s.is_home = 1 AND t.lang = ?
");
$stmt->execute([$lang_code]);
$services = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT n.id, n.created_at, t.title, t.content
    FROM news n
    JOIN news_translations t ON n.id = t.news_id
    WHERE n.is_published = 1 AND t.lang = ?
    ORDER BY n.created_at DESC LIMIT 3
");
$stmt->execute([$lang_code]);
$news = $stmt->fetchAll();

$stmt = $pdo->prepare("
    SELECT a.start_date, t.title, t.description
    FROM announcements a
    JOIN announcement_translations t ON a.id = t.announcement_id
    WHERE t.lang = ?
    ORDER BY a.start_date DESC LIMIT 3
");
$stmt->execute([$lang_code]);
$announcements = $stmt->fetchAll();

require 'includes/header.php';
require 'includes/nav.php';
?>

<section class="hw">
    <div class="hw-txt">
        <h2><?= $lang['welcome'] ?></h2>
        <p><?= $lang['description'] ?></p>
        <div class="hw-stats">
            <div class="stat">
                <span><?= $services_count ?></span>
                <p><?= $lang['services'] ?></p>
            </div>
            <div class="stat">
                <span><?= $users_count ?></span>
                <p><?= $lang['users'] ?? 'Users' ?></p>
            </div>
        </div>
    </div>
</section>


<div class="wrap">

    <?php if ($services): ?>
    <div class="news-sec">
        <h2><?= $lang['quick_services'] ?></h2>
        <div class="svc-grid">
            <?php foreach ($services as $s): ?>
            <div class="svc-card">
                <h3><?= htmlspecialchars($s['name']) ?></h3>
                <p><?= htmlspecialchars($s['description']) ?></p>
                <a href="service-details.php?id=<?= $s['id'] ?>"><?= $lang['service_details'] ?></a>
            </div>
            <?php endforeach; ?>
        </div>
        <div>
            <a href="services.php"><?= $lang['more_services'] ?></a>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($news): ?>
    <div class="news-sec">
        <h2><?= $lang['latest_news'] ?></h2>
        <div class="news-grid">
            <?php foreach ($news as $n): ?>
            <div class="news-card">
                <span class="news-dt"><?= date('Y-m-d', strtotime($n['created_at'])) ?></span>
                <h3><?= htmlspecialchars($n['title']) ?></h3>
                <p><?= htmlspecialchars(mb_substr($n['content'], 0, 100)) ?>...</p>
                <a href="news.php?id=<?= $n['id'] ?>" ><?= $lang['read_more'] ?></a>
            </div>
            <?php endforeach; ?>
        </div>
        <div>
            <a href="news.php"><?= $lang['more_news'] ?></a>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($announcements): ?>
    <div class="ann-sec">
        <h2><?= $lang['announcements'] ?></h2>
        <?php foreach ($announcements as $a): ?>
        <div class="box">
            <h3><?= htmlspecialchars($a['title']) ?></h3>
            <p><?= htmlspecialchars($a['description']) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

</div>

<?php require 'includes/footer.php'; ?>