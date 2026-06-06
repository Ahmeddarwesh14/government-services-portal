<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireStaff();

if (!isset($_GET['id'])) {
    header('Location: ' . SITE_URL . 'staff/dashboard.php');
    exit;
}

$request_id = (int) $_GET['id'];
$lang_code  = $_SESSION['lang'];
$errors = [];

$stmt = $pdo->prepare("
    SELECT r.*,
           u.full_name,
           st.name AS service_name
    FROM service_requests r
    JOIN users u ON u.id = r.user_id
    JOIN service_translations st
         ON st.service_id = r.service_id AND st.lang = ?
    WHERE r.id = ?
");
$stmt->execute([$lang_code, $request_id]);
$request = $stmt->fetch();

if (!$request) {
    die(htmlspecialchars($lang['no requests']));
}

$stmt = $pdo->prepare("SELECT field_name, field_value FROM request_data WHERE request_id = ?");
$stmt->execute([$request_id]);
$data = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT field_name, file_name FROM uploaded_files WHERE request_id = ?");
$stmt->execute([$request_id]);
$files = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $status = $_POST['status'] ?? '';
    $notes  = clean($_POST['notes'] ?? '');

    if (!in_array($status, ['approved', 'rejected'])) {
        $errors[] = $lang['Incorrect situation'];
    }

    if (empty($errors)) {
        $pdo->prepare("UPDATE service_requests SET status = ?, notes = ? WHERE id = ?")
            ->execute([$status, $notes, $request_id]);

        header('Location: ' . SITE_URL . 'staff/dashboard.php');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<br>
<div class="wrap">
<h2><?= $lang['review request'] ?></h2>

<p><strong><?= $lang['service name'] ?>:</strong> <?= htmlspecialchars($request['service_name']) ?></p>
<p><strong><?= $lang['full name'] ?>:</strong> <?= htmlspecialchars($request['full_name']) ?></p>
<p><strong><?= $lang['request number'] ?>:</strong> <?= htmlspecialchars($request['request_number']) ?></p>
<p><strong><?= $lang['status'] ?>:</strong> <?= $lang[$request['status']] ?? htmlspecialchars($request['status']) ?></p>

<br><hr><br>
<h2><?= $lang['submitted data'] ?></h2>
<ul>
<?php foreach ($data as $d): ?>
    <li>
        <strong><?= htmlspecialchars($d['field_name']) ?>:</strong>
        <?= htmlspecialchars($d['field_value']) ?>
    </li>
<?php endforeach; ?>
</ul>

<br><hr><br>
<h2><?= $lang['attachments'] ?></h2>
<ul>
<?php foreach ($files as $f): ?>
    <li>
        <?= htmlspecialchars($f['field_name']) ?> :
        <a href="<?= SITE_URL ?>uploads/documents/<?= htmlspecialchars($f['file_name']) ?>"
           target="_blank"><?= $lang['view file'] ?></a>
    </li>
<?php endforeach; ?>
</ul>

<br><hr><br>
<h2><?= $lang['decision'] ?></h2>
<div class="frm">
    
<?php if ($errors): ?>
    <div class="err">
        <?php foreach ($errors as $e): ?>
            <p><?= htmlspecialchars($e) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post">
    <label>
        <?= $lang['decision'] ?>:
        <select name="status" required>
            <option value=""><?= $lang['choose'] ?></option>
            <option value="approved"><?= $lang['approved'] ?></option>
            <option value="rejected"><?= $lang['rejected'] ?></option>
        </select>
    </label>
    <br><br>
    <textarea name="notes" rows="4"
              placeholder="<?= $lang['staff notes optional'] ?>"></textarea>
    <br><br>
    <button type="submit" class="btn"><?= $lang['save'] ?></button>
</form>
</div>
</div>
