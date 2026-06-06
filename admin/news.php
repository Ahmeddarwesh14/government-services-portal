<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

// حذف خبر
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_news'])) {
    $id = (int) $_POST['news_id'];
    $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([$id]);
    header('Location: news.php');
    exit;
}

// تبديل حالة النشر
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_publish'])) {
    $id = (int) $_POST['news_id'];
    $pdo->prepare("UPDATE news SET is_published = !is_published WHERE id = ?")->execute([$id]);
    header('Location: news.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT n.id, n.is_published, n.created_at, t.title
    FROM news n
    JOIN news_translations t ON n.id = t.news_id AND t.lang = ?
    ORDER BY n.created_at DESC
");
$stmt->execute([$_SESSION['lang']]);
$news_list = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">
<h2><?= $lang['news'] ?></h2>
<br>
<a class="btn-pri" href="add-news.php"><?= $lang['add news'] ?></a>
<br><br>

<table class="tbl">
<tr>
    <th>#</th>
    <th><?= $lang['name'] ?></th>
    <th><?= $lang['date'] ?></th>
    <th><?= $lang['status'] ?></th>
    <th><?= $lang['procedures'] ?></th>
</tr>

<?php foreach ($news_list as $n): ?>
<tr>
    <td><?= $n['id'] ?></td>
    <td><?= htmlspecialchars($n['title']) ?></td>
    <td><?= date('Y-m-d', strtotime($n['created_at'])) ?></td>
    <td>
        <form method="post">
            <input type="hidden" name="news_id" value="<?= $n['id'] ?>">
            <button type="submit" name="toggle_publish" class="btn-sm">
                <?= $n['is_published'] ? $lang['is_active'] : $lang['inactive'] ?>
            </button>
        </form>
    </td>
    <td>
        <form method="post"
              onsubmit="return confirm('<?= $lang['confirm_delete'] ?>')">
            <input type="hidden" name="news_id" value="<?= $n['id'] ?>">
            <button type="submit" name="delete_news" class="btn-del"><?= $lang['delete'] ?></button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
