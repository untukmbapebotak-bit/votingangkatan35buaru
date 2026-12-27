<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$flash = get_flash();
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= e(APP_NAME) ?></title>
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head><body>
<header class="topbar"><a class="brand" href="<?= BASE_URL ?>/index.php"><span class="brand-mark">A'35</span><span><?= e(APP_NAME) ?></span></a>
<nav><a href="<?= BASE_URL ?>/index.php">Beranda</a><?php if (is_admin()): ?><a href="<?= BASE_URL ?>/admin/dashboard.php">Admin</a><a href="<?= BASE_URL ?>/admin/logout.php">Keluar</a><?php endif; ?></nav></header>
<main class="container">
<?php if ($flash): ?><div class="alert <?= e($flash['type']) ?>"><?= e($flash['message']) ?></div><?php endif; ?>
