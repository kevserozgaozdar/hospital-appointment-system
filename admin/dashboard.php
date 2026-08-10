<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');

$userCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'patient'")->fetchColumn();
$doctorCount = $pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn();
$appointmentCount = $pdo->query('SELECT COUNT(*) FROM appointments')->fetchColumn();
$todayAppointmentCount = $pdo->query('SELECT COUNT(*) FROM appointments WHERE DATE(appointment_at) = CURDATE()')->fetchColumn();
$activeAppointmentCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status IN ('pending', 'approved', 'active')")->fetchColumn();
$cancelledAppointmentCount = $pdo->query("SELECT COUNT(*) FROM appointments WHERE status = 'cancelled'")->fetchColumn();

$recentAppointments = $pdo->query('SELECT appointments.id, appointments.appointment_at, appointments.status,
                                          users.name AS patient_name,
                                          doctors.name AS doctor_name,
                                          departments.name AS department_name
                                   FROM appointments
                                   INNER JOIN users ON users.id = appointments.user_id
                                   LEFT JOIN doctors ON doctors.id = appointments.doctor_id
                                   LEFT JOIN departments ON departments.id = doctors.department_id
                                   ORDER BY appointments.created_at DESC, appointments.id DESC
                                   LIMIT 5')->fetchAll();

$stats = [
    ['label' => 'Toplam Hasta', 'value' => $userCount, 'tone' => 'primary'],
    ['label' => 'Toplam Doktor', 'value' => $doctorCount, 'tone' => 'success'],
    ['label' => 'Toplam Randevu', 'value' => $appointmentCount, 'tone' => 'info'],
    ['label' => 'Bugunku Randevu', 'value' => $todayAppointmentCount, 'tone' => 'warning'],
    ['label' => 'Aktif Randevu', 'value' => $activeAppointmentCount, 'tone' => 'primary'],
    ['label' => 'Iptal Edilen', 'value' => $cancelledAppointmentCount, 'tone' => 'danger'],
];

$pageTitle = 'Admin Paneli';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="admin-dashboard-head">
    <div>
        <h1>Admin Paneli</h1>
        <p class="muted">Hasta, doktor ve randevu hareketlerini tek ekrandan takip edin.</p>
    </div>
    <div class="actions">
        <a class="button" href="doctors.php">Doktor Yonetimi</a>
        <a class="button secondary" href="appointments.php">Tum Randevular</a>
    </div>
</div>

<div class="admin-stats-grid">
    <?php foreach ($stats as $stat): ?>
        <article class="admin-stat-card admin-stat-<?= e($stat['tone']) ?>">
            <span><?= e($stat['label']) ?></span>
            <strong><?= (int) $stat['value'] ?></strong>
        </article>
    <?php endforeach; ?>
</div>

<section class="table-wrap admin-recent">
    <div class="section-title-row">
        <div>
            <h2>Son 5 Randevu</h2>
            <p class="muted">En son olusturulan randevular.</p>
        </div>
        <a class="button secondary" href="appointments.php">Tumunu Gor</a>
    </div>
    <table>
        <thead>
        <tr>
            <th>Hasta</th>
            <th>Doktor</th>
            <th>Brans</th>
            <th>Tarih - Saat</th>
            <th>Durum</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($recentAppointments as $appointment): ?>
            <tr>
                <td><?= e($appointment['patient_name']) ?></td>
                <td><?= e($appointment['doctor_name'] ?? 'Silinmis doktor') ?></td>
                <td><?= e($appointment['department_name'] ?? '-') ?></td>
                <td><?= e(date('d.m.Y H:i', strtotime($appointment['appointment_at']))) ?></td>
                <td>
                    <?php
                    $recentStatus = $appointment['status'] === 'active' ? 'approved' : $appointment['status'];
                    $recentStatusLabels = ['pending' => 'Beklemede', 'approved' => 'Onaylandi', 'cancelled' => 'Iptal edildi'];
                    ?>
                    <span class="status-pill status-<?= e($recentStatus) ?>">
                        <?= e($recentStatusLabels[$recentStatus] ?? $appointment['status']) ?>
                    </span>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$recentAppointments): ?>
            <tr>
                <td colspan="5">Henuz randevu yok.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
