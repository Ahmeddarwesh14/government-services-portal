<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth-check.php';

requireAdmin();

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = clean($_POST['title']   ?? '');
    $content     = clean($_POST['content'] ?? '');
    $lang_code   = $_POST['lang']          ?? 'ar';
    $is_published= isset($_POST['is_published']) ? 1 : 0;

    if ($title   === '') $errors[] = $lang['field label'] . ' ' . $lang['required'];
    if ($content === '') $errors[] = $lang['required_field'];

    if (empty($errors)) {
        $pdo->prepare("INSERT INTO news (is_published) VALUES (?)")->execute([$is_published]);
        $news_id = $pdo->lastInsertId();

        $pdo->prepare("
            INSERT INTO news_translations (news_id, lang, title, content)
            VALUES (?, ?, ?, ?)
        ")->execute([$news_id, $lang_code, $title, $content]);

        header('Location: news.php');
        exit;
    }
}

require __DIR__ . '/../includes/header.php';
?>

<div class="frm">
<h2><?= $lang['add news'] ?></h2>

<?php if (!empty($errors)): ?>
    <div class="err"><ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<form method="post">
    <label><?= $lang['name'] ?></label>
    <input type="text" name="title" required>

    <label><?= $lang['message'] ?></label>
    <textarea name="content" rows="6"></textarea>

    <label><?= $lang['language'] ?></label>
    <select name="lang">
        <option value="ar">العربية</option>
        <option value="en">English</option>
        <option value="ku">كوردى</option>
    </select>

    <label>
        <?= $lang['is_active'] ?>
        <input type="checkbox" name="is_published" checked>
    </label>

    <button type="submit" class="btn"><?= $lang['save'] ?></button>
    <a href="news.php"><?= $lang['cancel'] ?></a>
</form>
</div>
