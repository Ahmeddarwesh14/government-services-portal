<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

$lang_code = $_SESSION['lang'];

$stmt = $pdo->prepare("
    SELECT
        r.id,
        r.request_number,
        r.status,
        r.notes,
        r.created_at,
        u.full_name,
        t.name AS service_name
    FROM service_requests r
    JOIN users u ON r.user_id = u.id
    JOIN service_translations t ON t.service_id = r.service_id AND t.lang = ?
    ORDER BY r.created_at DESC
");
$stmt->execute([$lang_code]);
$requests = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">
    <h2><?= $lang['applications'] ?></h2>

    <?php if (empty($requests)): ?>
        <p><?= $lang['no_results'] ?></p>
    <?php else: ?>
    <table class="tbl">
        <tr>
            <th>#</th>
            <th><?= $lang['request number'] ?></th>
            <th><?= $lang['service name'] ?></th>
            <th><?= $lang['full name'] ?></th>
            <th><?= $lang['status'] ?></th>
            <th><?= $lang['notes'] ?></th>
            <th><?= $lang['date'] ?></th>
        </tr>
        <?php foreach ($requests as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['request_number']) ?></td>
            <td><?= htmlspecialchars($r['service_name']) ?></td>
            <td><?= htmlspecialchars($r['full_name']) ?></td>
            <td class="status-<?= $r['status'] ?>"><?= $lang[$r['status']] ?? htmlspecialchars($r['status']) ?></td>
            <td><?= $r['notes'] ? htmlspecialchars($r['notes']) : '-' ?></td>
            <td><?= date('Y-m-d', strtotime($r['created_at'])) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
