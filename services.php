<?php
require 'includes/config.php';

$lang_code = $_SESSION['lang'];
$category  = $_GET['category'] ?? 'all';

$sql    = "SELECT s.id, s.category, t.name, t.description FROM services s JOIN service_translations t ON s.id = t.service_id WHERE s.is_active = 1 AND t.lang = ?";
$params = [$lang_code];

if ($category !== 'all') {
    $sql    .= " AND s.category = ?";
    $params[] = $category;
}
$sql .= " ORDER BY s.id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$services = $stmt->fetchAll();

require 'includes/header.php';
require 'includes/nav.php';
?>

<main>
<div class="wrap">
    <div class="pg-ttl">
        <h1><?= $lang['all government services'] ?></h1>
        <p><?= $lang['choose the service you need from the following list'] ?></p>
    </div>

    <div class="svc-box">
        <aside class="cats">
            <h3><?= $lang['service categories'] ?></h3>
            <a href="services.php?category=all"       class="<?= $category === 'all'       ? 'active' : '' ?>"><?= $lang['all'] ?></a>
            <a href="services.php?category=documents" class="<?= $category === 'documents' ? 'active' : '' ?>"><?= $lang['documents'] ?></a>
            <a href="services.php?category=health"    class="<?= $category === 'health'    ? 'active' : '' ?>"><?= $lang['health'] ?></a>
            <a href="services.php?category=education" class="<?= $category === 'education' ? 'active' : '' ?>"><?= $lang['education'] ?></a>
            <a href="services.php?category=finance"   class="<?= $category === 'finance'   ? 'active' : '' ?>"><?= $lang['finance'] ?></a>
            <a href="services.php?category=other"     class="<?= $category === 'other'     ? 'active' : '' ?>"><?= $lang['other'] ?></a>
        </aside>

        <section class="svc-list">
            <?php if ($services): ?>
            <div class="svc-grid">
                <?php foreach ($services as $s): ?>
                <div class="svc-card">
                    <h3><?= htmlspecialchars($s['name']) ?></h3>
                    <p><?= htmlspecialchars($s['description']) ?></p>
                    <a href="service-details.php?id=<?= $s['id'] ?>"><?= $lang['service_details'] ?></a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
                <p><?= $lang['no services found'] ?></p>
            <?php endif; ?>
        </section>
    </div>
</div>
</main>

<?php require 'includes/footer.php'; ?>
