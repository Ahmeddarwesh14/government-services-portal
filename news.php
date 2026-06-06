<?php
require 'includes/config.php';

$lang_code = $_SESSION['lang'];

// عرض خبر واحد كامل
if (isset($_GET['id'])) {
    $news_id = (int) $_GET['id'];

    $stmt = $pdo->prepare("
        SELECT n.id, n.created_at, t.title, t.content
        FROM news n
        JOIN news_translations t ON n.id = t.news_id
        WHERE n.is_published = 1 AND t.lang = ? AND n.id = ?
    ");
    $stmt->execute([$lang_code, $news_id]);
    $single = $stmt->fetch();

    require 'includes/header.php';
    require 'includes/nav.php';
    ?>
    <div class="wrap">
        <?php if ($single): ?>
        <div class="svc-dtl">
            <span class="news-dt"><?= date('Y-m-d', strtotime($single['created_at'])) ?></span>
            <h2><?= htmlspecialchars($single['title']) ?></h2>
            <p><?= nl2br(htmlspecialchars($single['content'])) ?></p>
            <a href="news.php"><?= $lang['more_news'] ?></a>
        </div>
        <?php else: ?>
            <p><?= $lang['no_results'] ?></p>
        <?php endif; ?>
    </div>
    <?php
    require 'includes/footer.php';
    exit;
}

// قائمة الأخبار
$stmt = $pdo->prepare("
    SELECT n.id, n.created_at, t.title, t.content
    FROM news n
    JOIN news_translations t ON n.id = t.news_id
    WHERE n.is_published = 1 AND t.lang = ?
    ORDER BY n.created_at DESC
");
$stmt->execute([$lang_code]);
$news_list = $stmt->fetchAll();

require 'includes/header.php';
require 'includes/nav.php';
?>

<div class="wrap">
    <h1 class="pg-h1"><?= $lang['news'] ?></h1>

    <?php if (empty($news_list)): ?>
        <p><?= $lang['no_results'] ?></p>
    <?php else: ?>
        <div class="news-grid">
            <?php foreach ($news_list as $n): ?>
            <div class="news-card">
                <span class="news-dt"><?= date('Y-m-d', strtotime($n['created_at'])) ?></span>
                <h3><?= htmlspecialchars($n['title']) ?></h3>
                <p><?= htmlspecialchars(mb_substr($n['content'], 0, 150)) ?>...</p>
                <a href="news.php?id=<?= $n['id'] ?>" class="read-more"><?= $lang['read_more'] ?></a>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require 'includes/footer.php'; ?>
