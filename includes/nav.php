<nav class="nav">
    <ul class="nav-list">
        <li><a href="<?= SITE_URL ?>index.php"><?php echo $lang['home']; ?></a></li>
        <li><a href="<?= SITE_URL ?>services.php"><?php echo $lang['services']; ?></a></li>
        <li><a href="<?= SITE_URL ?>news.php"><?php echo $lang['news']; ?></a></li>
        <li><a href="<?= SITE_URL ?>about.php"><?php echo $lang['about']; ?></a></li>
    </ul>
</nav>

<div class="srch">
    <form action="<?= SITE_URL ?>search.php" method="GET">
        <input type="text" name="q"
               placeholder="<?php echo $lang['search']; ?>">
        <button type="submit">
            <?php echo $lang['search']; ?>
        </button>
    </form>
</div>