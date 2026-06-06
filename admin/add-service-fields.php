<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

$errors  = [];
$success = '';
$lang_code = $_SESSION['lang'] ?? 'en';

$preselect = isset($_GET['service_id']) ? (int) $_GET['service_id'] : 0;


$stmt = $pdo->prepare("
    SELECT s.id, IFNULL(t.name, CONCAT('Service #', s.id)) AS name
    FROM services s
    LEFT JOIN service_translations t ON t.service_id = s.id AND t.lang = ?
    ORDER BY s.id DESC
");
$stmt->execute([$lang_code]);
$services = $stmt->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $service_id      = (int) ($_POST['service_id'] ?? 0);
    $field_name      = trim(preg_replace('/[^a-z0-9_]/', '_', strtolower($_POST['field_name'] ?? '')));
    $field_label     = clean($_POST['field_label'] ?? '');
    $field_type      = $_POST['field_type'] ?? 'text';
    $is_required     = isset($_POST['is_required']) ? 1 : 0;
    $select_options  = clean($_POST['select_options'] ?? '');
    $field_order     = (int) ($_POST['field_order'] ?? 0);

    $allowed_types = ['text', 'number', 'date', 'email', 'textarea', 'select', 'file'];
    if (!in_array($field_type, $allowed_types)) $field_type = 'text';


    if ($service_id === 0)    $errors[] = $lang['select service'];
    if ($field_name === '' || $field_name === '_') $errors[] = $lang['field name'] . ' ' . $lang['required_field'];
    if ($field_label === '')  $errors[] = $lang['field label'] . ' ' . $lang['required_field'];

    if (empty($errors)) {
        $stmt = $pdo->prepare("
            INSERT INTO service_fields
                (service_id, field_name, field_label, field_type, is_required, select_options, field_order)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$service_id, $field_name, $field_label, $field_type, $is_required, $select_options, $field_order]);

        $success   = $lang['saved successfully'];
        $preselect = $service_id;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="frm">
    <h2><?= $lang['add service field'] ?></h2>

    <?php if ($errors): ?>
        <div class="err">
            <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="ok"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="post">
        <label><?= $lang['select service'] ?></label>
        <select name="service_id" required>
            <option value=""><?= $lang['choose'] ?></option>
            <?php foreach ($services as $s): ?>
                <option value="<?= $s['id'] ?>" <?= $s['id'] == $preselect ? 'selected' : '' ?>>
                    #<?= $s['id'] ?> — <?= htmlspecialchars($s['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label><?= $lang['field name'] ?></label>
        <input type="text" name="field_name" value="<?= htmlspecialchars($_POST['field_name'] ?? '') ?>" placeholder="e.g. birth_date" required>
        <small><?= $lang['field_name_note'] ?></small>

        <label><?= $lang['field label'] ?></label>
        <input type="text" name="field_label" value="<?= htmlspecialchars($_POST['field_label'] ?? '') ?>" placeholder="<?= $lang['field_label_placeholder'] ?>" required>

        <label><?= $lang['field type'] ?></label>
        <select name="field_type" id="field_type_select">
            <?php
            $types = ['text'=>'Text','number'=>'Number','date'=>'Date','email'=>'Email','textarea'=>'Textarea','select'=>'Select (Dropdown)','file'=>'File Upload'];
            foreach ($types as $val => $label):
            ?>
            <option value="<?= $val ?>" <?= (($_POST['field_type']??'text')===$val)?'selected':'' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>

        <div id="select_options_row" style="display:none;">
            <label><?= $lang['select options'] ?></label>
            <input type="text" name="select_options" value="<?= htmlspecialchars($_POST['select_options'] ?? '') ?>" placeholder="option1,option2,option3">
            <small><?= $lang['select_options_note'] ?></small>
        </div>

        <label><?= $lang['field order'] ?></label>
        <input type="number" name="field_order" value="<?= htmlspecialchars($_POST['field_order'] ?? '0') ?>" min="0">

        <label>
            <input type="checkbox" name="is_required" value="1" <?= isset($_POST['is_required']) ? 'checked' : '' ?>>
            <?= $lang['required'] ?>
        </label>

        <div>
            <button type="submit" class="btn-pri"><?= $lang['save'] ?></button>
            <a href="services.php" class="btn btn-out"><?= $lang['cancel'] ?></a>
        </div>
    </form>
</div>

<script>
// تفعيل/إلغاء خيارات القائمة
const typeSelect = document.getElementById('field_type_select');
const optionsRow = document.getElementById('select_options_row');

function toggleOptions() {
    optionsRow.style.display = typeSelect.value === 'select' ? 'block' : 'none';
}

typeSelect.addEventListener('change', toggleOptions);
// تشغيل عند تحميل الصفحة للتحقق من الحالة الافتراضية
toggleOptions();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>