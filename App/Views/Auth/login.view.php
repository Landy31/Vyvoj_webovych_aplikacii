<?php
/** @var string|null $error */
/** @var \Framework\Support\LinkGenerator $link */
$view->setLayout(null);
$escape = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prihlásenie | E-Clothing</title>
    <link rel="stylesheet" href="<?= $link->asset('css/e-clothing.css') ?>">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-card">
            <a class="auth-brand" href="<?= $link->url('auth.login') ?>">
                <img src="<?= $link->asset('images/logo.png') ?>" alt="E-Clothing">
                <span>E-Clothing</span>
            </a>

            <p class="eyebrow">ADMINISTRÁCIA INTERNETOVÉHO OBCHODU</p>
            <h1>Prihlásenie</h1>
            <p class="auth-description">Prihláste sa pomocou testovacieho alebo prideleného používateľského účtu.</p>

            <?php if ($error !== null) : ?>
                <div class="crud-alert auth-error" role="alert"><?= $escape($error) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= $link->url('auth.login') ?>" class="auth-form">
                <div class="field">
                    <label for="username">Prihlasovacie meno</label>
                    <input id="username" name="username" type="text" autocomplete="username" maxlength="50" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Heslo</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <button class="button button-primary auth-submit" type="submit">Prihlásiť sa</button>
            </form>

            <p class="auth-footnote">Účty na testovanie nájdete v súbore README.md.</p>
        </section>
    </main>
</body>
</html>
