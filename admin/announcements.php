<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

// حذف إعلان
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_ann'])) {
    $id = (int) $_POST['ann_id'];
    $pdo->prepare("DELETE FROM announcements WHERE id = ?")->execute([$id]);
    header('Location: announcements.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT a.id, a.start_date, t.title
    FROM announcements a
    JOIN announcement_translations t ON a.id = t.announcement_id AND t.lang = ?
    ORDER BY a.start_date DESC
");
$stmt->execute([$_SESSION['lang']]);
$list = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">
<h2><?= $lang['announcements'] ?></h2>
<br>
<a class="btn-pri" href="add-announcement.php"><?= $lang['add an ad'] ?></a>
<br><br>

<?php if (empty($list)): ?>
    <p><?= $lang['no_results'] ?></p>
<?php else: ?>

<table class="tbl">
<tr>
    <th>#</th>
    <th><?= $lang['name'] ?></th>
    <th><?= $lang['date'] ?></th>
    <th><?= $lang['procedures'] ?></th>
</tr>

<?php foreach ($list as $a): ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= htmlspecialchars($a['title']) ?></td>
    <td><?= htmlspecialchars($a['start_date']) ?></td>
    <td>
        <form method="post"
              onsubmit="return confirm('<?= $lang['confirm_delete'] ?>')">
            <input type="hidden" name="ann_id" value="<?= $a['id'] ?>">
            <button type="submit" name="delete_ann" class="btn-del"><?= $lang['delete'] ?></button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php endif; ?>

</div>
