<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('patient');

$doctorId = (int) ($_GET['doctor_id'] ?? $_POST['doctor_id'] ?? 0);

$doctorStmt = $pdo->prepare('SELECT doctors.id, doctors.name, departments.name AS department_name
                             FROM doctors
                             INNER JOIN departments ON departments.id = doctors.department_id
                             WHERE doctors.id = ?');
$doctorStmt->execute([$doctorId]);
$doctor = $doctorStmt->fetch();

if (!$doctor) {
    set_flash('error', 'Doktor bulunamadi.');
    redirect('doctors.php');
}

$errors = [];
$selectedDate = $_POST['appointment_date'] ?? $_GET['appointment_date'] ?? date('Y-m-d');
$selectedTime = $_POST['appointment_time'] ?? '';

function appointment_slots(): array
{
    $slots = [];
    $start = new DateTime('08:00');
    $end = new DateTime('17:00');

    while ($start < $end) {
        $time = $start->format('H:i');
        if ($time < '12:00' || $time >= '13:00') {
            $slots[] = $time;
        }
        $start->modify('+30 minutes');
    }

    return $slots;
}

function valid_date_string(string $date): bool
{
    $parsed = DateTime::createFromFormat('Y-m-d', $date);
    return $parsed && $parsed->format('Y-m-d') === $date;
}

$slots = appointment_slots();
$busyStmt = $pdo->prepare("SELECT DATE_FORMAT(appointment_at, '%H:%i') AS appointment_time
                           FROM appointments
                           WHERE doctor_id = ?
                             AND DATE(appointment_at) = ?
                             AND status IN ('pending', 'approved', 'active')");
$busyStmt->execute([$doctorId, valid_date_string($selectedDate) ? $selectedDate : date('Y-m-d')]);
$busySlots = $busyStmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentDate = $selectedDate;
    $appointmentTime = $selectedTime;
    $appointmentAt = "$appointmentDate $appointmentTime:00";

    if (!$appointmentDate || !$appointmentTime) {
        $errors[] = 'Randevu tarihi ve saati zorunludur.';
    } elseif (!valid_date_string($appointmentDate)) {
        $errors[] = 'Gecerli bir randevu tarihi seciniz.';
    } elseif (!in_array($appointmentTime, $slots, true)) {
        $errors[] = 'Gecerli bir randevu saati seciniz.';
    } elseif (strtotime($appointmentAt) < time()) {
        $errors[] = 'Gecmis bir tarih veya saat secilemez.';
    }

    if (!$errors) {
        $check = $pdo->prepare("SELECT id FROM appointments WHERE doctor_id = ? AND appointment_at = ? AND status IN ('pending', 'approved', 'active') LIMIT 1");
        $check->execute([$doctorId, $appointmentAt]);

        if ($check->fetch()) {
            $errors[] = 'Bu doktor icin secilen tarih ve saat dolu.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO appointments (user_id, doctor_id, appointment_at, status) VALUES (?, ?, ?, ?)');
            $stmt->execute([current_user()['id'], $doctorId, $appointmentAt, 'pending']);
            set_flash('success', 'Randevu basariyla olusturuldu.');
            redirect('appointments.php');
        }
    }
}

$pageTitle = 'Randevu Al';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="panel">
    <h1>Randevu Al</h1>
    <p><strong><?= e($doctor['name']) ?></strong> - <?= e($doctor['department_name']) ?></p>
    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <form method="post">
        <input type="hidden" name="doctor_id" value="<?= (int) $doctor['id'] ?>">
        <label>Randevu Tarihi
            <input type="date" name="appointment_date" min="<?= date('Y-m-d') ?>" value="<?= e($selectedDate) ?>" data-slot-date required>
        </label>
        <div>
            <p class="slot-title">Randevu Saati</p>
            <div class="slot-grid">
                <?php foreach ($slots as $slot): ?>
                    <?php
                    $slotAt = strtotime($selectedDate . ' ' . $slot . ':00');
                    $isBusy = in_array($slot, $busySlots, true);
                    $isPast = $slotAt < time();
                    $isDisabled = $isBusy || $isPast;
                    ?>
                    <label class="slot-option <?= $isDisabled ? 'is-disabled' : '' ?>">
                        <input
                            type="radio"
                            name="appointment_time"
                            value="<?= e($slot) ?>"
                            <?= $selectedTime === $slot ? 'checked' : '' ?>
                            <?= $isDisabled ? 'disabled' : '' ?>
                            required
                        >
                        <span><?= e($slot) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <p class="muted slot-help">12:00 - 13:00 ogle arasi oldugu icin listelenmez. Dolu veya gecmis saatler pasiftir.</p>
        </div>
        <button type="submit">Randevu Olustur</button>
    </form>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
