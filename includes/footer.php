<?php
declare(strict_types=1);

$socialLinks = $socialLinks ?? [
    ['title' => 'Telegram', 'url' => setting_value('social_telegram', '#')],
    ['title' => 'VK', 'url' => setting_value('social_vk', '#')],
    ['title' => 'Instagram', 'url' => setting_value('social_instagram', '#')],
];
?>
<footer class="site-footer">
    <div class="site-footer__inner">
        <a class="site-footer__logo" href="<?= e(base_url('index.php')) ?>" aria-label="Royal Suit">
            <img class="site-footer__logo-image" src="<?= e(asset('assets/images/logo/logo.png')) ?>" alt="Royal Suit">
        </a>

        <nav class="site-footer__socials" aria-label="Социальные сети">
            <?php foreach ($socialLinks as $link): ?>
                <a class="site-footer__social-link" href="<?= e($link['url']) ?>"><?= e($link['title']) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</footer>
