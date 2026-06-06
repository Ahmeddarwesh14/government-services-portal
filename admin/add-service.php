<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name         = clean($_POST['name'] ?? '');
    $description  = clean($_POST['description'] ?? '');
    $requirements = clean($_POST['requirements'] ?? '');
    $category     = clean($_POST['category'] ?? 'other');
    $lang_code    = $_POST['lang'] ?? 'ar';
    $is_home      = isset($_POST['is_home'])   ? 1 : 0;
    $is_active    = isset($_POST['is_active']) ? 1 : 0;

    if ($name === '')        $errors[] = $lang['service name required'];
    if ($description === '') $errors[] = $lang['service description required'];

    if (empty($errors)) {
        $pdo->prepare("INSERT INTO services (category, is_home, is_active) VALUES (?, ?, ?)")
            ->execute([$category, $is_home, $is_active]);
        $service_id = $pdo->lastInsertId();

        $pdo->prepare("
            INSERT INTO service_translations (service_id, lang, name, description, requirements)
            VALUES (?, ?, ?, ?, ?)
        ")->execute([$service_id, $lang_code, $name, $description, $requirements]);

        header('Location: add-service-fields.php?service_id=' . $service_id);
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="frm">
    <h2><?= $lang['add service'] ?></h2>

    <?php if (!empty($errors)): ?>
        <div class="err">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post">
        <label><?= $lang['service name'] ?></label>
        <input type="text" name="name" required>

        <label><?= $lang['service Description'] ?></label>
        <textarea name="description" rows="4"></textarea>

        <label><?= $lang['service requirements'] ?></label>
        <textarea name="requirements" rows="3"></textarea>

        <label><?= $lang['category'] ?></label>
        <select name="category">
            <option value="documents"><?= $lang['documents'] ?></option>
            <option value="health"><?= $lang['health'] ?></option>
            <option value="education"><?= $lang['education'] ?></option>
            <option value="finance"><?= $lang['finance'] ?></option>
            <option value="other"><?= $lang['other'] ?></option>
        </select>

        <label><?= $lang['language'] ?></label>
        <select name="lang">
            <option value="ar">العربية</option>
            <option value="en">English</option>
            <option value="ku">كوردى</option>
        </select>

        <label>
            <input type="checkbox" name="is_home">
            <?= $lang['show_on_home'] ?>
        </label>

        <label>
            <input type="checkbox" name="is_active" checked>
            <?= $lang['Service activation'] ?>
        </label>
        
        <button type="submit" class="btn"><?= $lang['save'] ?></button>
        <a href="services.php"><?= $lang['cancel'] ?></a>
    </form>
</div>
