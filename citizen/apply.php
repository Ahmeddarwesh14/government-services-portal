<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireCitizen();

if (!isset($_GET['service_id'])) {
    header("Location: ../services.php");
    exit;
}

$service_id = (int) $_GET['service_id'];
$user_id    = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM services WHERE id = ? AND is_active = 1");
$stmt->execute([$service_id]);
$service = $stmt->fetch();

if (!$service) {
    header("Location: ../services.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM service_fields WHERE service_id = ? ORDER BY field_order");
$stmt->execute([$service_id]);
$fields = $stmt->fetchAll();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    foreach ($fields as $field) {
        $name = $field['field_name'];

        if ($field['field_type'] === 'file') {
            if ($field['is_required'] && (!isset($_FILES[$name]) || empty($_FILES[$name]['name']))) {
                $errors[] = htmlspecialchars($field['field_label']) . ' ' . $lang['required_field'];
            }
            if (isset($_FILES[$name]) && $_FILES[$name]['error'] === 0) {
                if (!allowed_file($_FILES[$name]['name'])) {
                    $errors[] = htmlspecialchars($field['field_label']) . ': ' . $lang['file_type_not_allowed'];
                }
                if ($_FILES[$name]['size'] > 5 * 1024 * 1024) {
                    $errors[] = htmlspecialchars($field['field_label']) . ': ' . $lang['file_too_large'];
                }
            }
        } else {
            $value = trim($_POST[$name] ?? '');
            if ($field['is_required'] && $value === '') {
                $errors[] = htmlspecialchars($field['field_label']) . ' ' . $lang['required_field'];
            }
        }
    }

    if (empty($errors)) {
        $request_number = 'REQ-' . strtoupper(substr(uniqid(), -8));

        $pdo->prepare("
            INSERT INTO service_requests (request_number, user_id, service_id)
            VALUES (?, ?, ?)
        ")->execute([$request_number, $user_id, $service_id]);
        $request_id = $pdo->lastInsertId();

        foreach ($fields as $field) {
            if ($field['field_type'] !== 'file') {
                $value = trim($_POST[$field['field_name']] ?? '');
                $pdo->prepare("
                    INSERT INTO request_data (request_id, field_name, field_value)
                    VALUES (?, ?, ?)
                ")->execute([$request_id, $field['field_name'], $value]);
            }
        }

        foreach ($fields as $field) {
            if ($field['field_type'] === 'file' && isset($_FILES[$field['field_name']]) && $_FILES[$field['field_name']]['error'] === 0) {
                $ext  = strtolower(pathinfo($_FILES[$field['field_name']]['name'], PATHINFO_EXTENSION));
                $file = uniqid() . '.' . $ext;
                move_uploaded_file(
                    $_FILES[$field['field_name']]['tmp_name'],
                    __DIR__ . '/../uploads/documents/' . $file
                );
                $pdo->prepare("
                    INSERT INTO uploaded_files (request_id, field_name, file_name)
                    VALUES (?, ?, ?)
                ")->execute([$request_id, $field['field_name'], $file]);
            }
        }

        header("Location: dashboard.php?msg=success");
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
require __DIR__ . '/../includes/nav.php';
?>

<div class="frm">
    <h2><?= $lang['apply for service'] ?></h2>

    <?php if ($errors): ?>
        <ul class="err">
            <?php foreach ($errors as $e): ?>
                <li><?= $e ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <?php foreach ($fields as $field): ?>
            <label>
                <?= htmlspecialchars($field['field_label']) ?>
                <?php if ($field['is_required']): ?><span class="req">*</span><?php endif; ?>
            </label>

            <?php if ($field['field_type'] === 'text'): ?>
                <input type="text" name="<?= htmlspecialchars($field['field_name']) ?>">

            <?php elseif ($field['field_type'] === 'number'): ?>
                <input type="number" name="<?= htmlspecialchars($field['field_name']) ?>">

            <?php elseif ($field['field_type'] === 'date'): ?>
                <input type="date" name="<?= htmlspecialchars($field['field_name']) ?>">

            <?php elseif ($field['field_type'] === 'email'): ?>
                <input type="email" name="<?= htmlspecialchars($field['field_name']) ?>">

            <?php elseif ($field['field_type'] === 'textarea'): ?>
                <textarea name="<?= htmlspecialchars($field['field_name']) ?>"></textarea>

            <?php elseif ($field['field_type'] === 'select'): ?>
                <select name="<?= htmlspecialchars($field['field_name']) ?>">
                    <option value=""><?= $lang['choose'] ?></option>
                    <?php foreach (explode(',', $field['select_options']) as $opt): ?>
                        <option value="<?= htmlspecialchars(trim($opt)) ?>"><?= htmlspecialchars(trim($opt)) ?></option>
                    <?php endforeach; ?>
                </select>

            <?php elseif ($field['field_type'] === 'file'): ?>
                <input type="file" name="<?= htmlspecialchars($field['field_name']) ?>">
                <small><?= $lang['allowed_file_types'] ?></small>
            <?php endif; ?>
        <?php endforeach; ?>

        <button type="submit" class="btn"><?= $lang['submit application'] ?></button>
    </form>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>
