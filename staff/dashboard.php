<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireStaff();

$lang_code = $_SESSION['lang'];


$stmt = $pdo->prepare("
    SELECT 
        r.id,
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
    ORDER BY r.created_at DESC
");
$stmt->execute([$lang_code]);
$requests = $stmt->fetchAll();

require __DIR__ . '/../includes/header.php';
?>

<div class="wrap">

    <h2><?= $lang['staff dashboard']; ?></h2>
    <p><?= $lang['incoming requests']; ?></p>

    <br>
    <a href="<?= SITE_URL ?>staff/manage_requests.php" class="btn-pri">
    <?= $lang['manage requests']; ?>
    </a>
    <br><br>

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