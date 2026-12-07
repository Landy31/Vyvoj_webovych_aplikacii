<?php
/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$isLoggedIn = $user->isLoggedIn();
$role = $isLoggedIn ? $user->getRole() : null;
$isAdmin = $role === 'admin';
$roleLabels = [
    'admin' => 'Administrátor',
    'support' => 'Zákaznícka podpora',
    'customer' => 'Zákazník',
    'visitor' => 'Návštevník (testovací účet)',
];
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= App\Configuration::APP_NAME ?> | Administrácia</title>
    <link rel="stylesheet" href="<?= $link->asset('css/e-clothing.css') ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= $isLoggedIn ? $link->url('home.index') : $link->url('auth.login') ?>">
        <img src="<?= $link->asset('images/logo.png') ?>" alt="E-Clothing logo" class="brand-logo">
        <span class="brand-name">E-Clothing</span>
        <span class="brand-section">Administrácia</span>
    </a>
    <div class="account-area">
        <?php if ($isLoggedIn) : ?>
            <span class="avatar" aria-hidden="true">EC</span>
            <div class="account-copy">
                <strong><?= $escape($user->getName()) ?></strong>
                <small><?= $escape($roleLabels[$role] ?? $role) ?></small>
            </div>
            <form method="post" action="<?= $link->url('auth.logout') ?>" class="logout-form">
                <button class="logout-link logout-button" type="submit">Odhlásiť sa</button>
            </form>
        <?php else : ?>
            <a class="logout-link" href="<?= $link->url('auth.login') ?>">Prihlásiť sa</a>
        <?php endif; ?>
    </div>
</header>
<div class="app-layout">
    <aside class="sidebar">
        <p class="sidebar-heading">SPRÁVA OBCHODU</p>
        <nav class="side-nav" aria-label="Hlavná navigácia">
            <?php if ($isLoggedIn) : ?>
                <a href="<?= $link->url('home.index') ?>"><span class="nav-icon" aria-hidden="true">⌂</span> Prehľad</a>
                <a href="<?= $link->url('product.index') ?>"><span class="nav-icon" aria-hidden="true">◇</span> Produkty</a>
                <?php if ($isAdmin) : ?>
                    <a href="<?= $link->url('product.add') ?>"><span class="nav-icon" aria-hidden="true">＋</span> Pridať produkt</a>
                <?php endif; ?>
                <a href="<?= $link->url('category.index') ?>"><span class="nav-icon" aria-hidden="true">▦</span> Kategórie</a>
                <a href="#objednavky"><span class="nav-icon" aria-hidden="true">▤</span> Objednávky</a>
                <a href="#sklad"><span class="nav-icon" aria-hidden="true">▦</span> Skladové zásoby</a>
                <a href="#nastavenia"><span class="nav-icon" aria-hidden="true">⚙</span> Nastavenia</a>
            <?php else : ?>
                <a href="<?= $link->url('auth.login') ?>"><span class="nav-icon" aria-hidden="true">↪</span> Prihlásenie</a>
            <?php endif; ?>
        </nav>
    </aside>
    <main class="main-content">
        <?= $contentHTML ?>
    </main>
</div>
<script src="<?= $link->asset('js/e-clothing.js') ?>" defer></script>
</body>
</html>
