<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

// حذف خدمة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_service'])) {
    $id = (int) $_POST['service_id'];
    $pdo->prepare("DELETE FROM services WHERE id = ?")->execute([$id]);
    header('Location: services.php');
    exit;
}

// تبديل حالة الخدمة
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {
    $id = (int) $_POST['service_id'];
    $pdo->prepare("UPDATE services SET is_active = !is_active WHERE id = ?")->execute([$id]);
    header('Location: services.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT s.id, s.is_active, t.name, t.description
    FROM services s
    JOIN service_translations t ON t.service_id = s.id AND t.lang = ?
    ORDER BY s.id DESC
");
$stmt->execute([$_SESSION['lang']]);
$services = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">
<h2><?= $lang['service management'] ?></h2>
<br>
<a class="btn-pri" href="add-service.php"><?= $lang['add service'] ?></a>
<br><br>

<table class="tbl">
<tr>
    <th>#</th>
    <th><?= $lang['name'] ?></th>
    <th><?= $lang['service Description'] ?></th>
    <th><?= $lang['case'] ?></th>
    <th><?= $lang['procedures'] ?></th>
</tr>

<?php foreach ($services as $s): ?>
<tr>
    <td><?= $s['id'] ?></td>
    <td><?= htmlspecialchars($s['name']) ?></td>
    <td><?= htmlspecialchars($s['description']) ?></td>
    <td>
        <form method="post">
            <input type="hidden" name="service_id" value="<?= $s['id'] ?>">
            <button type="submit" name="toggle_status" class="btn-sm">
                <?= $s['is_active'] ? $lang['is_active'] : $lang['inactive'] ?>
            </button>
        </form>
    </td>
    <td>
        <a href="edit-service.php?id=<?= $s['id'] ?>"><?= $lang['edit'] ?></a>
        |
        <form method="post"
              onsubmit="return confirm('<?= $lang['confirm_delete'] ?>')">
            <input type="hidden" name="service_id" value="<?= $s['id'] ?>">
            <button type="submit" name="delete_service" class="btn-del"><?= $lang['delete'] ?></button>
        </form>
    </td>
</tr>
<?php endforeach; ?>
</table>
</div>
