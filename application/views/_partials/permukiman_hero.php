<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<header class="housing-list-hero">
    <span class="housing-list-title-icon"><i class="la <?= html_escape($icon) ?>" aria-hidden="true"></i></span>
    <div>
        <h1><?= html_escape($title) ?></h1>
        <?php if (!empty($description)): ?>
            <p><?= html_escape($description) ?></p>
        <?php endif; ?>
    </div>
</header>
