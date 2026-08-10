<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('patient');

$departmentId = (int) ($_GET['department_id'] ?? 0);
$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();

$sql = 'SELECT doctors.id, doctors.name, doctors.email, doctors.phone, doctors.photo, departments.name AS department_name
        FROM doctors
        INNER JOIN departments ON departments.id = doctors.department_id';
$params = [];

if ($departmentId > 0) {
    $sql .= ' WHERE departments.id = ?';
    $params[] = $departmentId;
}

$sql .= ' ORDER BY departments.name, doctors.name';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$doctors = $stmt->fetchAll();

$pageTitle = 'Doktor Listesi';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Doktor Listesi</h1>
<section class="panel">
    <form method="get">
        <label>Bransa Gore Filtrele
            <select name="department_id">
                <option value="0">Tum branslar</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= (int) $department['id'] ?>" <?= $departmentId === (int) $department['id'] ? 'selected' : '' ?>>
                        <?= e($department['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filtrele</button>
    </form>
</section>
<div class="grid">
    <?php foreach ($doctors as $doctor): ?>
        <?php $photoSrc = $doctor['photo'] ? '../' . $doctor['photo'] : '../assets/img/default-doctor.svg'; ?>
        <article class="card">
            <img class="doctor-card-photo" src="<?= e($photoSrc) ?>" alt="<?= e($doctor['name']) ?>">
            <span class="badge"><?= e($doctor['department_name']) ?></span>
            <h2><?= e($doctor['name']) ?></h2>
            <p class="muted"><?= e($doctor['email']) ?></p>
            <p><?= e($doctor['phone']) ?></p>
            <a class="button" href="appointment_create.php?doctor_id=<?= (int) $doctor['id'] ?>">Randevu Al</a>
        </article>
    <?php endforeach; ?>
    <?php if (!$doctors): ?>
        <p class="muted">Bu filtreye uygun doktor bulunamadi.</p>
    <?php endif; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
