<?php
$user = isset($failed) ? null : currentUser();
$flash = takeFlash();

$path = explode('?', $_SERVER['REQUEST_URI'])[0];
$current = fn (string $link): string => $link === $path ? 'aria-current="page"' : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - Camagru</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="stylesheet" href="/style.css">
</head>
<body class="page-<?= e($name) ?>">
    <header class="header">
        <div class="header-inner">
            <a class="logo" href="/"><img src="/favicon.svg" alt="" width="32" height="32">Camagru</a>
            <nav class="nav">
                <a href="/" <?= $current('/') ?>>Galerie</a>
                <a href="/editor" <?= $current('/editor') ?>>Éditeur</a>
                <?php if ($user !== null): ?>
                    <a href="/profile" <?= $current('/profile') ?>>Profil</a>
                    <form action="/logout" method="post">
                        <?= csrfField() ?>
                        <button>Déconnexion</button>
                    </form>
                <?php else: ?>
                    <a href="/login" <?= $current('/login') ?>>Connexion</a>
                    <a href="/register" <?= $current('/register') ?>>Inscription</a>
                <?php endif ?>
            </nav>
        </div>
    </header>

    <main class="main">
        <h1><?= e($title) ?></h1>
        <?php if ($flash !== null): ?>
            <p class="notice"><?= e($flash) ?></p>
        <?php endif ?>
        <?php foreach ($errors ?? [] as $error): ?>
            <p class="notice notice-error"><?= e($error) ?></p>
        <?php endforeach ?>
        <?= $content ?>
    </main>

    <footer class="footer">Camagru, projet 42</footer>
</body>
</html>
