<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireCitizen();

$user_id   = $_SESSION['user_id'];
$lang_code = $_SESSION['lang'] ?? 'ar';

/* الفلترة */
$status = $_GET['status'] ?? 'all';


$sql = "
    SELECT r.id,
           r.request_number,
           r.status,
           r.notes,               
           r.created_at,
           t.name AS service_name
    FROM service_requests r
    JOIN service_translations t
         ON t.service_id = r.service_id
        AND t.lang = ?
    WHERE r.user_id = ?
";

$params = [$lang_code, $user_id];

if ($status !== 'all') {
    $sql .= " AND r.status = ? ";
    $params[] = $status;
}

$sql .= " ORDER BY r.created_at DESC ";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/nav.php';
?>

<div class="wrap">

<h2><?= $lang['my requests']; ?></h2>

<div class="filter-bar">
    <a href="<?= SITE_URL ?>citizen/my_requests.php?status=all"><?= $lang['all']; ?></a> |
    <a href="<?= SITE_URL ?>citizen/my_requests.php?status=pending"><?= $lang['pending']; ?></a> |
    <a href="<?= SITE_URL ?>citizen/my_requests.php?status=approved"><?= $lang['approved']; ?></a> |
    <a href="<?= SITE_URL ?>citizen/my_requests.php?status=rejected"><?= $lang['rejected']; ?></a>
</div>

<?php if (empty($requests)): ?>
    <p><?= $lang['no requests']; ?></p>
<?php else: ?>

<table class="tbl">
<tr>
    <th>#</th>
    <th><?= $lang['request number']; ?></th>
    <th><?= $lang['service name']; ?></th>
    <th><?= $lang['status']; ?></th>
    <th><?= $lang['notes']; ?></th>
    <th><?= $lang['date']; ?></th>
</tr>

<?php foreach ($requests as $r): ?>
<tr>
    <td><?= $r['id']; ?></td>
    <td><?= htmlspecialchars($r['request_number']); ?></td>
    <td><?= htmlspecialchars($r['service_name']); ?></td>
    <td class="status-<?= $r['status']; ?>"><?= $lang[$r['status']] ?? $r['status']; ?></td>
    <td><?= !empty($r['notes']) ? htmlspecialchars($r['notes']) : '-'; ?></td>

    <td><?= date('Y-m-d', strtotime($r['created_at'])); ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php endif; ?>

</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
