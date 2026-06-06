<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = clean($_POST['title']       ?? '');
    $description = clean($_POST['description'] ?? '');
    $start_date  = $_POST['start_date']        ?? date('Y-m-d');
    $lang_code   = $_POST['lang']              ?? 'ar';

    if ($title === '') $errors[] = $lang['required_field'];

    if (empty($errors)) {
        $pdo->prepare("INSERT INTO announcements (start_date) VALUES (?)")->execute([$start_date]);
        $ann_id = $pdo->lastInsertId();

        $pdo->prepare("
            INSERT INTO announcement_translations (announcement_id, lang, title, description)
            VALUES (?, ?, ?, ?)
        ")->execute([$ann_id, $lang_code, $title, $description]);

        header('Location: announcements.php');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="frm">
<h2><?= $lang['add an ad'] ?></h2>

<?php if (!empty($errors)): ?>
    <div class="err"><ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post">
    <label><?= $lang['name'] ?></label>
    <input type="text" name="title" required>

    <label><?= $lang['service Description'] ?></label>
    <textarea name="description" rows="4"></textarea>

    <label><?= $lang['date'] ?></label>
    <input type="date" name="start_date" value="<?= date('Y-m-d') ?>">

    <label><?= $lang['language'] ?></label>
    <select name="lang">
        <option value="ar">العربية</option>
        <option value="en">English</option>
        <option value="ku">كوردى</option>
    </select>

    <button type="submit" class="btn"><?= $lang['save'] ?></button>
    <a href="announcements.php"><?= $lang['cancel'] ?></a>
</form>
</div>
