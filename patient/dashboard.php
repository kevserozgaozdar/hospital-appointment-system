<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('patient');

$user = current_user();

$appointmentCount = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE user_id = ? AND status IN ('pending', 'approved', 'active')");
$appointmentCount->execute([$user['id']]);

$doctorCount = $pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn();
$departmentCount = $pdo->query('SELECT COUNT(*) FROM departments')->fetchColumn();

$pageTitle = 'Hasta Paneli';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Hasta Paneli</h1>
<p class="muted">Hos geldiniz, <?= e($user['name']) ?>.</p>
<div class="grid">
    <article class="card">
        <h2><?= (int) $appointmentCount->fetchColumn() ?></h2>
        <p>Aktif randevum</p>
    </article>
    <article class="card">
        <h2><?= (int) $doctorCount ?></h2>
        <p>Doktor</p>
    </article>
    <article class="card">
        <h2><?= (int) $departmentCount ?></h2>
        <p>Brans</p>
    </article>
</div>
<div class="actions">
    <a class="button" href="doctors.php">Doktor Sec ve Randevu Al</a>
    <a class="button secondary" href="appointments.php">Randevularimi Gor</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
