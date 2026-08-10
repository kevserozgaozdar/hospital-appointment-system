<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');

$statusLabels = [
    'pending' => 'Beklemede',
    'approved' => 'Onaylandı',
    'cancelled' => 'İptal edildi',
];
$allowedStatuses = array_keys($statusLabels);
$redirectPath = 'appointments.php';
if (!empty($_SERVER['QUERY_STRING'])) {
    $redirectPath .= '?' . $_SERVER['QUERY_STRING'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentId = (int) ($_POST['appointment_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($appointmentId <= 0 || !in_array($status, $allowedStatuses, true)) {
        set_flash('error', 'Geçersiz randevu durumu.');
        redirect($redirectPath);
    }

    $exists = $pdo->prepare('SELECT id FROM appointments WHERE id = ? LIMIT 1');
    $exists->execute([$appointmentId]);
    if (!$exists->fetch()) {
        set_flash('error', 'Randevu bulunamadı.');
        redirect($redirectPath);
    }

    $stmt = $pdo->prepare('UPDATE appointments SET status = ? WHERE id = ?');
    $stmt->execute([$status, $appointmentId]);
    set_flash('success', 'Randevu durumu güncellendi.');
    redirect($redirectPath);
}

$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
$patientName = trim($_GET['patient_name'] ?? '');
$doctorName = trim($_GET['doctor_name'] ?? '');
$departmentId = (int) ($_GET['department_id'] ?? 0);
$appointmentDate = trim($_GET['appointment_date'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$sql = 'SELECT appointments.id, appointments.appointment_at, appointments.status,
               users.name AS patient_name, users.email AS patient_email,
               doctors.name AS doctor_name, departments.name AS department_name
        FROM appointments
        INNER JOIN users ON users.id = appointments.user_id
        LEFT JOIN doctors ON doctors.id = appointments.doctor_id
        LEFT JOIN departments ON departments.id = doctors.department_id';
$where = [];
$params = [];

if ($patientName !== '') {
    $where[] = 'users.name LIKE ?';
    $params[] = '%' . $patientName . '%';
}
if ($doctorName !== '') {
    $where[] = 'doctors.name LIKE ?';
    $params[] = '%' . $doctorName . '%';
}
if ($departmentId > 0) {
    $where[] = 'departments.id = ?';
    $params[] = $departmentId;
}
if ($appointmentDate !== '') {
    $where[] = 'DATE(appointments.appointment_at) = ?';
    $params[] = $appointmentDate;
}
if (in_array($statusFilter, $allowedStatuses, true)) {
    $where[] = 'appointments.status = ?';
    $params[] = $statusFilter;
}

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY appointments.appointment_at DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$appointments = $stmt->fetchAll();

$pageTitle = 'Tum Randevular';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Tum Randevular</h1>
<section class="panel appointment-filters">
    <form method="get">
        <label>Hasta Adi
            <input type="text" name="patient_name" value="<?= e($patientName) ?>" placeholder="Hasta ara">
        </label>
        <label>Doktor Adi
            <input type="text" name="doctor_name" value="<?= e($doctorName) ?>" placeholder="Doktor ara">
        </label>
        <label>Brans
            <select name="department_id">
                <option value="0">Tum branslar</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= (int) $department['id'] ?>" <?= $departmentId === (int) $department['id'] ? 'selected' : '' ?>>
                        <?= e($department['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Tarih
            <input type="date" name="appointment_date" value="<?= e($appointmentDate) ?>">
        </label>
        <label>Durum
            <select name="status">
                <option value="">Tum durumlar</option>
                <?php foreach ($statusLabels as $statusValue => $statusLabel): ?>
                    <option value="<?= e($statusValue) ?>" <?= $statusFilter === $statusValue ? 'selected' : '' ?>>
                        <?= e($statusLabel) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <div class="actions">
            <button type="submit">Filtrele</button>
            <a class="button secondary" href="appointments.php">Temizle</a>
        </div>
    </form>
</section>
<section class="table-wrap">
    <table>
        <thead>
        <tr>
            <th>Hasta</th>
            <th>Doktor</th>
            <th>Brans</th>
            <th>Tarih</th>
            <th>Durum</th>
            <th>İşlem</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($appointments as $appointment): ?>
            <tr>
                <td>
                    <?= e($appointment['patient_name']) ?><br>
                    <span class="muted"><?= e($appointment['patient_email']) ?></span>
                </td>
                <td><?= e($appointment['doctor_name'] ?? 'Silinmis doktor') ?></td>
                <td><?= e($appointment['department_name'] ?? '-') ?></td>
                <td><?= e(date('d.m.Y H:i', strtotime($appointment['appointment_at']))) ?></td>
                <td>
                    <span class="status-pill status-<?= e($appointment['status']) ?>">
                        <?= e($statusLabels[$appointment['status']] ?? $appointment['status']) ?>
                    </span>
                </td>
                <td>
                    <form class="status-form" method="post">
                        <input type="hidden" name="appointment_id" value="<?= (int) $appointment['id'] ?>">
                        <select name="status" required>
                            <?php foreach ($statusLabels as $statusValue => $statusLabel): ?>
                                <option value="<?= e($statusValue) ?>" <?= $appointment['status'] === $statusValue ? 'selected' : '' ?>>
                                    <?= e($statusLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit">Güncelle</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$appointments): ?>
            <tr>
                <td colspan="6">Randevu bulunamadı.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
