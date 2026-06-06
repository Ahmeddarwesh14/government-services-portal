<?php
require 'includes/config.php';
require 'includes/header.php';
require 'includes/nav.php';
?>

<div class="wrap">
    <div class="svc-dtl">
        <h2><?= $lang['about'] ?></h2>
        <p><?= $lang['description'] ?></p>

        <br>
        <h3 class="sub-ttl"><?= $lang['our_goals'] ?></h3>
        <p><?= $lang['goals_text'] ?></p>

        <br>
        <h3 class="sub-ttl"><?= $lang['available_services'] ?></h3>
        <p><?= $lang['available_services_text'] ?></p>

        <br>
        <a href="services.php" class="btn"><?= $lang['services'] ?></a>
    </div>
</div>

<?php require 'includes/footer.php'; ?>