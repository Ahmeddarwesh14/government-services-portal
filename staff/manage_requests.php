<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireStaff();

$lang_code = $_SESSION['lang'] ?? 'ar';

/* الفلترة حسب الحالة */
$status = $_GET['status'] ?? 'all';
$params = [$lang_code];

$sql = "
    SELECT r.id,
           r.request_number,
           r.status,
           r.notes,
           r.created_at,
           u.full_name,
           st.name AS service_name
    FROM service_requests r
    JOIN users u ON u.id = r.user_id
    JOIN service_translations st
         ON st.service_id = r.service_id
        AND st.lang = ?
";

if ($status !== 'all') {
    $sql .= " WHERE r.status = ? ";
    $params[] = $status;
}

$sql .= " ORDER BY r.created_at DESC ";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$requests = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">

<h2><?= $lang['manage requests']; ?></h2>

<!-- الفلاتر -->
<div class="filter-bar">
    <a href="?status=all"><?= $lang['all']; ?></a> |
    <a href="?status=pending"><?= $lang['pending']; ?></a> |
    <a href="?status=approved"><?= $lang['approved']; ?></a> |
    <a href="?status=rejected"><?= $lang['rejected']; ?></a>
</div>

<table class="tbl">
<tr>
    <th>#</th>
    <th><?= $lang['request number']; ?></th>
    <th><?= $lang['full name']; ?></th>
    <th><?= $lang['service name']; ?></th>
    <th><?= $lang['status']; ?></th>
    <th><?= $lang['notes']; ?></th>
    <th><?= $lang['date']; ?></th>
    <th><?= $lang['procedures']; ?></th>
</tr>

<?php if ($requests): ?>
    <?php foreach ($requests as $r): ?>
        <tr>
            <td><?= $r['id']; ?></td>
            <td><?= htmlspecialchars($r['request_number']); ?></td>
            <td><?= htmlspecialchars($r['full_name']); ?></td>
            <td><?= htmlspecialchars($r['service_name']); ?></td>
            <td class="status-<?= $r['status']; ?>"><?= $lang[$r['status']]; ?></td>
            <td><?= !empty($r['notes']) ? htmlspecialchars($r['notes']) : '-'; ?></td>
            <td><?= date('Y-m-d', strtotime($r['created_at'])); ?></td>
            <td>
                <a href="<?= SITE_URL ?>staff/review_request.php?id=<?= $r['id']; ?>">
                    <?= $lang['review']; ?>
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="7"><?= $lang['no requests']; ?></td>
    </tr>
<?php endif; ?>
</table>
</div>