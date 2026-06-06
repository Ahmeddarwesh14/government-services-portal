<?php
require 'includes/config.php';

$q        = '';
$services = [];
$news     = [];

if (!empty($_GET['q'])) {
    $q         = trim($_GET['q']);
    $lang_code = $_SESSION['lang'];
    $like      = '%' . $q . '%';

    $stmt = $pdo->prepare("
        SELECT s.id, t.name, t.description
        FROM services s
        JOIN service_translations t ON s.id = t.service_id
        WHERE s.is_active = 1 AND t.lang = ?
          AND (t.name LIKE ? OR t.description LIKE ?)
    ");
    $stmt->execute([$lang_code, $like, $like]);
    $services = $stmt->fetchAll();

    $stmt = $pdo->prepare("
        SELECT n.created_at, t.title, t.content
        FROM news n
        JOIN news_translations t ON n.id = t.news_id
        WHERE n.is_published = 1 AND t.lang = ?
          AND (t.title LIKE ? OR t.content LIKE ?)
        ORDER BY n.created_at DESC
    ");
    $stmt->execute([$lang_code, $like, $like]);
    $news = $stmt->fetchAll();
}

require 'includes/header.php';
require 'includes/nav.php';
?>

<div class="wrap">
    <h1><?= $lang['search_results'] ?></h1>

    <?php if ($q): ?>
        <p><?= $lang['search results for'] ?> <strong><?= htmlspecialchars($q) ?></strong></p>
    <?php endif; ?>

    <?php if (!$q): ?>
        <p><?= $lang['please enter search term'] ?></p>

    <?php elseif (empty($services) && empty($news)): ?>
        <p><?= $lang['no_results'] ?></p>

    <?php else: ?>
        <?php if ($services): ?>
            <h2><?= $lang['services'] ?> (<?= count($services) ?>)</h2>
            <?php foreach ($services as $s): ?>
            <div class="box">
                <h3><?= htmlspecialchars($s['name']) ?></h3>
                <p><?= htmlspecialchars($s['description']) ?></p>
                <a href="<?= SITE_URL ?>service-details.php?id=<?= $s['id'] ?>"><?= $lang['service_details'] ?></a>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <?php if ($news): ?>
            <h2><?= $lang['news'] ?> (<?= count($news) ?>)</h2>
            <?php foreach ($news as $n): ?>
            <div class="box">
                <h3><?= htmlspecialchars($n['title']) ?></h3>
                <p><?= htmlspecialchars(mb_substr($n['content'], 0, 120)) ?>...</p>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
