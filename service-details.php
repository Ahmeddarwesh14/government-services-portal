<?php
require 'includes/config.php';

/* التحقق من وجود الخدمة */
if (!isset($_GET['id'])) {
    header('Location: services.php');
    exit;
}

$service_id = (int) $_GET['id'];
$lang_code  = $_SESSION['lang'];


$stmt = $pdo->prepare("
    SELECT 
        s.id,
        s.category,
        s.is_active,
        t.name,
        t.description,
        t.requirements
    FROM services s
    JOIN service_translations t
        ON t.service_id = s.id
       AND t.lang = ?
    WHERE s.id = ? AND s.is_active = 1
");
$stmt->execute([$lang_code, $service_id]);
$service = $stmt->fetch();

if (!$service) {
    header('Location: services.php');
    exit;
}

require 'includes/header.php';
require 'includes/nav.php';
?>

<div class="wrap">

<div class="svc-dtl">
    <h2><?= htmlspecialchars($service['name']); ?></h2>

    <div class="svc-meta">
        <strong><?= $lang['category']; ?>:</strong>
        <?= htmlspecialchars($service['category']); ?>
    </div>

    <p>
        <?= nl2br(htmlspecialchars($service['description'])); ?>
    </p>

    <?php if (!empty($service['requirements'])): ?>
        <div class="svc-req">
            <h4><?= $lang['service requirements']; ?></h4>
            <p><?= nl2br(htmlspecialchars($service['requirements'])); ?></p>
        </div>
    <?php endif; ?>

<?php if (isset($_SESSION['user_id'], $_SESSION['user_role']) && $_SESSION['user_role'] === 'citizen'): ?>
        <a href="<?= SITE_URL ?>citizen/apply.php?service_id=<?= $service['id']; ?>"
           class="apply-btn">
            <?= $lang['apply for service']; ?>
        </a>
    <?php else: ?>
        <a href="<?= SITE_URL ?>auth/register.php" class="apply-btn">
            <?= $lang['register to apply']; ?>
        </a>
    <?php endif; ?>

</div>
</div>
<?php require 'includes/footer.php'; ?>