<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('patient');

$stmt = $pdo->prepare('SELECT appointments.id, appointments.appointment_at, appointments.status,
                              doctors.name AS doctor_name, departments.name AS department_name
                       FROM appointments
                       LEFT JOIN doctors ON doctors.id = appointments.doctor_id
                       LEFT JOIN departments ON departments.id = doctors.department_id
                       WHERE appointments.user_id = ?
                       ORDER BY appointments.appointment_at DESC');
$stmt->execute([current_user()['id']]);
$appointments = $stmt->fetchAll();
$statusLabels = [
    'pending' => 'Beklemede',
    'approved' => 'Onaylandi',
    'cancelled' => 'Iptal edildi',
    'active' => 'Onaylandi',
];

$pageTitle = 'Randevularim';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Randevularim</h1>
<section class="table-wrap">
    <table>
        <thead>
        <tr>
            <th>Doktor</th>
            <th>Brans</th>
            <th>Tarih</th>
            <th>Durum</th>
            <th>Islem</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($appointments as $appointment): ?>
            <tr>
                <td><?= e($appointment['doctor_name'] ?? 'Silinmis doktor') ?></td>
                <td><?= e($appointment['department_name'] ?? '-') ?></td>
                <td><?= e(date('d.m.Y H:i', strtotime($appointment['appointment_at']))) ?></td>
                <td>
                    <span class="status-pill status-<?= e($appointment['status'] === 'active' ? 'approved' : $appointment['status']) ?>">
                        <?= e($statusLabels[$appointment['status']] ?? $appointment['status']) ?>
                    </span>
                </td>
                <td>
                    <?php if (in_array($appointment['status'], ['pending', 'approved', 'active'], true)): ?>
                        <form method="post" action="appointment_cancel.php" data-confirm="Randevuyu iptal etmek istiyor musunuz?">
                            <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">
                            <button class="danger" type="submit">Iptal Et</button>
                        </form>
                    <?php else: ?>
                        <span class="muted">-</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$appointments): ?>
            <tr>
                <td colspan="5">Henuz randevunuz yok.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
