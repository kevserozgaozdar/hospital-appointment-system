<?php
$basePath = $basePath ?? '.';
$pageTitle = $pageTitle ?? 'Hastane Randevu Sistemi';
$user = current_user();
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= e($basePath) ?>/assets/css/style.css">
</head>
<body>
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light w-100">
        <div class="container-fluid px-0">
            <a class="navbar-brand brand" href="<?= e($basePath) ?>/index.php">
                <span class="brand-mark">+</span>
                <span>Hastane Randevu</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <?php if ($user && $user['role'] === 'patient'): ?>
                        <a class="nav-link" href="<?= e($basePath) ?>/patient/dashboard.php">Hasta Paneli</a>
                        <a class="nav-link" href="<?= e($basePath) ?>/patient/doctors.php">Doktorlar</a>
                        <a class="nav-link" href="<?= e($basePath) ?>/patient/appointments.php">Randevularim</a>
                        <a class="nav-link" href="<?= e($basePath) ?>/patient/profile.php">Profilim</a>
                        <a class="nav-link nav-user disabled" aria-disabled="true"><?= e($user['name']) ?></a>
                        <a class="btn btn-outline-primary btn-sm" href="<?= e($basePath) ?>/logout.php">Cikis</a>
                    <?php elseif ($user && $user['role'] === 'admin'): ?>
                        <a class="nav-link" href="<?= e($basePath) ?>/admin/dashboard.php">Admin Paneli</a>
                        <a class="nav-link" href="<?= e($basePath) ?>/admin/doctors.php">Doktorlar</a>
                        <a class="nav-link" href="<?= e($basePath) ?>/admin/appointments.php">Tum Randevular</a>
                        <a class="nav-link nav-user disabled" aria-disabled="true"><?= e($user['name']) ?></a>
                        <a class="btn btn-outline-primary btn-sm" href="<?= e($basePath) ?>/logout.php">Cikis</a>
                    <?php else: ?>
                        <a class="nav-link" href="<?= e($basePath) ?>/login.php">Giris</a>
                        <a class="btn btn-primary btn-sm" href="<?= e($basePath) ?>/register.php">Kayit Ol</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>
<main class="container page-shell">
<?php if ($flash = get_flash()): ?>
    <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
<?php endif; ?>
