<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    $target = current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'patient/dashboard.php';
    redirect($target);
}

$pageTitle = 'Hastane Randevu Sistemi';
$basePath = '.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <h1>Hastane Randevu Sistemi</h1>
    <p class="muted">Hasta kaydi, doktor listeleme, bransa gore filtreleme ve randevu yonetimi icin sade bir PHP + MySQL uygulamasi.</p>
    <div class="actions">
        <a class="button" href="login.php">Giris Yap</a>
        <a class="button secondary" href="register.php">Kayit Ol</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
