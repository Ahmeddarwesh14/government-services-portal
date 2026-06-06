<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header('Location: services.php');
    exit;
}

$service_id = (int) $_GET['id'];
$errors = [];

$stmt = $pdo->prepare("
    SELECT s.category, s.is_home, s.is_active,
           t.name, t.description, t.requirements, t.lang
    FROM services s
    JOIN service_translations t ON t.service_id = s.id
    WHERE s.id = ? AND t.lang = ?
");
$stmt->execute([$service_id, $_SESSION['lang']]);
$service = $stmt->fetch();

if (!$service) {
    header('Location: services.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = clean($_POST['name'] ?? '');
    $desc         = clean($_POST['description'] ?? '');
    $requirements = clean($_POST['requirements'] ?? '');
    $category     = clean($_POST['category'] ?? '');
    $lang_code    = $_POST['lang'] ?? 'ar';
    $is_active    = isset($_POST['is_active']) ? 1 : 0;
    $is_home      = isset($_POST['is_home'])   ? 1 : 0;

    if ($name === '') $errors[] = $lang['service name required'];
    if ($desc === '') $errors[] = $lang['service description required'];

    if (empty($errors)) {
        $pdo->prepare("UPDATE services SET category = ?, is_home = ?, is_active = ? WHERE id = ?")
            ->execute([$category, $is_home, $is_active, $service_id]);

        $pdo->prepare("
            UPDATE service_translations
            SET name = ?, description = ?, requirements = ?
            WHERE service_id = ? AND lang = ?
        ")->execute([$name, $desc, $requirements, $service_id, $lang_code]);

        header('Location: services.php');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="frm">
<h2><?= $lang['edit'] ?></h2>

<?php if ($errors): ?>
<div class="err">
    <?php foreach ($errors as $e): ?>
        <p><?= htmlspecialchars($e) ?></p>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<form method="post">
    <label><?= $lang['service name'] ?></label>
    <input type="text" name="name"
           value="<?= htmlspecialchars($service['name']) ?>" required>

    <label><?= $lang['service Description'] ?></label>
    <textarea name="description" rows="4"><?= htmlspecialchars($service['description']) ?></textarea>

    <label><?= $lang['service requirements'] ?></label>
    <textarea name="requirements" rows="3"><?= htmlspecialchars($service['requirements'] ?? '') ?></textarea>

    <label><?= $lang['category'] ?></label>
    <select name="category">
        <option value="documents" <?= $service['category'] === 'documents' ? 'selected' : '' ?>><?= $lang['documents'] ?></option>
        <option value="health"    <?= $service['category'] === 'health'    ? 'selected' : '' ?>><?= $lang['health'] ?></option>
        <option value="education" <?= $service['category'] === 'education' ? 'selected' : '' ?>><?= $lang['education'] ?></option>
        <option value="finance"   <?= $service['category'] === 'finance'   ? 'selected' : '' ?>><?= $lang['finance'] ?></option>
        <option value="other"     <?= $service['category'] === 'other'     ? 'selected' : '' ?>><?= $lang['other'] ?></option>
    </select>

    <label><?= $lang['language'] ?></label>
    <select name="lang">
        <option value="ar" <?= $service['lang'] === 'ar' ? 'selected' : '' ?>>العربية</option>
        <option value="en" <?= $service['lang'] === 'en' ? 'selected' : '' ?>>English</option>
        <option value="ku" <?= $service['lang'] === 'ku' ? 'selected' : '' ?>>كوردى</option>
    </select>

    <label>
        <input type="checkbox" name="is_active" <?= $service['is_active']?'checked':'' ?>>
        <?= $lang['Service activation'] ?>
    </label>

    <label>
        <input type="checkbox" name="is_home" <?= $service['is_home']?'checked':'' ?>>
        <?= $lang['show_on_home'] ?>
    </label>

    <br>
    <a href="add-service-fields.php?service_id=<?= $service_id ?>"><?= $lang['add service field'] ?></a>
    <br><br>

    <button type="submit" class="btn"><?= $lang['save'] ?></button>
    <a href="services.php"><?= $lang['cancel'] ?></a>
</form>
</div>
