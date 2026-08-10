<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');

$departments = $pdo->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
$errors = [];
$allowedPhotoExtensions = ['jpg', 'jpeg', 'png'];
$allowedPhotoMimeTypes = ['image/jpeg', 'image/png'];
$maxPhotoSize = 2 * 1024 * 1024;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $departmentId = (int) ($_POST['department_id'] ?? 0);
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $photoPath = null;
    $photo = $_FILES['photo'] ?? null;

    if ($name === '') {
        $errors[] = 'Doktor adi zorunludur.';
    }
    if ($departmentId <= 0) {
        $errors[] = 'Brans seciniz.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Gecerli bir e-posta giriniz.';
    }
    if ($photo && $photo['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($photo['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Fotograf yuklenirken bir hata olustu.';
        } elseif ($photo['size'] > $maxPhotoSize) {
            $errors[] = 'Fotograf boyutu en fazla 2 MB olabilir.';
        } else {
            $extension = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));
            $mimeType = '';
            $mimeCheckFailed = false;

            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mimeType = $finfo ? finfo_file($finfo, $photo['tmp_name']) : '';
                if ($finfo) {
                    finfo_close($finfo);
                }
            } else {
                $mimeCheckFailed = true;
                $errors[] = 'Sunucuda MIME kontrolu icin fileinfo eklentisi aktif olmalidir.';
            }

            if (!$mimeCheckFailed && (!in_array($extension, $allowedPhotoExtensions, true) || !in_array($mimeType, $allowedPhotoMimeTypes, true))) {
                $errors[] = 'Sadece JPG, JPEG veya PNG fotograf yukleyebilirsiniz.';
            }
        }
    }

    if (!$errors) {
        if ($photo && $photo['error'] !== UPLOAD_ERR_NO_FILE) {
            $extension = strtolower(pathinfo($photo['name'], PATHINFO_EXTENSION));
            $uploadDir = __DIR__ . '/../uploads/doctors';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileName = 'doctor_' . date('YmdHis') . '_' . bin2hex(random_bytes(8)) . '.' . $extension;
            $targetPath = $uploadDir . '/' . $fileName;

            if (move_uploaded_file($photo['tmp_name'], $targetPath)) {
                $photoPath = 'uploads/doctors/' . $fileName;
            } else {
                $errors[] = 'Fotograf kaydedilemedi.';
            }
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO doctors (department_id, name, email, phone, photo) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$departmentId, $name, $email, $phone, $photoPath]);
        set_flash('success', 'Doktor eklendi.');
        redirect('doctors.php');
    }
}

$doctors = $pdo->query('SELECT doctors.id, doctors.name, doctors.email, doctors.phone, doctors.photo, departments.name AS department_name
                        FROM doctors
                        INNER JOIN departments ON departments.id = doctors.department_id
                        ORDER BY departments.name, doctors.name')->fetchAll();

$pageTitle = 'Doktor Yonetimi';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Doktor Yonetimi</h1>
<section class="panel">
    <h2>Doktor Ekle</h2>
    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <form method="post" enctype="multipart/form-data">
        <label>Doktor Adi
            <input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required>
        </label>
        <label>Brans
            <select name="department_id" required>
                <option value="">Seciniz</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= (int) $department['id'] ?>" <?= (int) ($_POST['department_id'] ?? 0) === (int) $department['id'] ? 'selected' : '' ?>>
                        <?= e($department['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>E-posta
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>">
        </label>
        <label>Telefon
            <input type="text" name="phone" value="<?= e($_POST['phone'] ?? '') ?>">
        </label>
        <label>Fotograf
            <input type="file" name="photo" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
            <span class="muted">JPG, JPEG veya PNG. Maksimum 2 MB.</span>
        </label>
        <button type="submit">Doktor Ekle</button>
    </form>
</section>
<section class="table-wrap">
    <h2>Doktorlar</h2>
    <table>
        <thead>
        <tr>
            <th>Fotograf</th>
            <th>Ad</th>
            <th>Brans</th>
            <th>E-posta</th>
            <th>Telefon</th>
            <th>Islem</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($doctors as $doctor): ?>
            <?php $photoSrc = $doctor['photo'] ? '../' . $doctor['photo'] : '../assets/img/default-doctor.svg'; ?>
            <tr>
                <td>
                    <img class="doctor-thumb" src="<?= e($photoSrc) ?>" alt="<?= e($doctor['name']) ?>">
                </td>
                <td><?= e($doctor['name']) ?></td>
                <td><?= e($doctor['department_name']) ?></td>
                <td><?= e($doctor['email']) ?></td>
                <td><?= e($doctor['phone']) ?></td>
                <td>
                    <form method="post" action="doctor_delete.php" data-confirm="Doktoru silmek istiyor musunuz?">
                        <input type="hidden" name="doctor_id" value="<?= (int) $doctor['id'] ?>">
                        <button class="danger" type="submit">Sil</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$doctors): ?>
            <tr>
                <td colspan="6">Henuz doktor yok.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
