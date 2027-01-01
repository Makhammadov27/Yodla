<?php

use App\Core\Auth;
use App\Core\Session;
use App\Core\Url;

$me = Auth::user();
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$here = '/' . trim(substr($uri, strlen(Url::base())), '/');
$current = fn (string $prefix) => str_starts_with($here, $prefix) ? ' aria-current="page"' : '';
$fullTitle = $title && !str_contains($title, 'Yodla') ? $title . ' — Yodla' : ($title ?: 'Yodla');
$sections = [
    '/words' => ['So‘zlar', 'book'],
    '/decks' => ['To‘plamlar', 'layers'],
    '/exercises' => ['Mashqlar', 'play'],
    '/reviews' => ['Reja', 'calendar'],
];
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= e($fullTitle) ?></title>
    <?php if ($description): ?>
        <meta name="description" content="<?= e($description) ?>">
        <meta property="og:description" content="<?= e($description) ?>">
    <?php endif; ?>
    <?php if ($noindex): ?>
        <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <meta property="og:title" content="<?= e($fullTitle) ?>">
    <meta name="theme-color" content="#f7f8fc" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#10142a" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="<?= asset('img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <script src="<?= asset('js/app.js') ?>" defer blocking="render"></script>
</head>
<body>
<?php require BASE_PATH . '/app/Views/partials/loader.php'; ?>
<a class="skip-link" href="#main">Asosiy qismga o‘tish</a>

<header class="site-header">
    <div class="wrap site-header-row">
        <a class="brand" href="<?= url('/') ?>">
            <img src="<?= asset('img/favicon.svg') ?>" alt="" width="30" height="30">
            <span>Yodla</span>
        </a>

        <nav class="sections" aria-label="Asosiy bo‘limlar">
            <?php foreach ($sections as $path => [$label, $icon]): ?>
                <a href="<?= url($path) ?>"<?= $current($path) ?>><?= icon($icon) ?><span><?= $label ?></span></a>
            <?php endforeach; ?>
        </nav>

        <div class="account">
            <?php if ($me): ?>
                <details class="menu">
                    <summary aria-label="Hisob menyusi: <?= e($me['name']) ?>">
                        <span class="avatar" aria-hidden="true"><?= e(mb_substr($me['name'], 0, 1)) ?></span>
                        <span class="menu-name"><?= e(explode(' ', $me['name'])[0]) ?></span>
                    </summary>
                    <div class="menu-list">
                        <p><?= e($me['name']) ?><small><?= e($me['role_name']) ?></small></p>
                        <a href="<?= url('/dashboard') ?>">Kabinet</a>
                        <a href="<?= url('/profile') ?>">Profil sozlamalari</a>
                        <a href="<?= url('/media') ?>">Fayllar</a>
                        <?php if ($me['role'] === 'admin'): ?>
                            <a href="<?= url('/admin/users') ?>">Foydalanuvchilar</a>
                            <a href="<?= url('/admin/messages') ?>">Aloqa xabarlari</a>
                        <?php endif; ?>
                        <?= csrf_button('/logout', 'Chiqish', 'menu-button') ?>
                    </div>
                </details>
            <?php else: ?>
                <a class="btn btn-quiet" href="<?= url('/login') ?>">Kirish</a>
                <a class="btn btn-primary only-wide" href="<?= url('/register') ?>">Boshlash</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main id="main" class="wrap" tabindex="-1">
    <?php foreach (Session::messages() as $message): ?>
        <p class="alert alert-<?= e($message['type']) ?>" role="status"><?= e($message['text']) ?></p>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="site-footer">
    <div class="wrap site-footer-row">
        <p><strong>Yodla</strong> — xorijiy til lug‘ati va takrorlash tizimi. O‘quv loyihasi, <?= date('Y') ?>.</p>
        <nav aria-label="Qo‘shimcha sahifalar">
            <a href="<?= url('/about') ?>">Biz haqimizda</a>
            <a href="<?= url('/media') ?>">Fayllar</a>
            <a href="<?= url('/contact') ?>">Aloqa</a>
        </nav>
    </div>
</footer>
</body>
</html>
