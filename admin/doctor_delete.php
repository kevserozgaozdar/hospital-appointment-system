<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('doctors.php');
}

$doctorId = (int) ($_POST['doctor_id'] ?? 0);
$photoStmt = $pdo->prepare('SELECT photo FROM doctors WHERE id = ?');
$photoStmt->execute([$doctorId]);
$doctor = $photoStmt->fetch();

$stmt = $pdo->prepare('DELETE FROM doctors WHERE id = ?');
$stmt->execute([$doctorId]);

if ($stmt->rowCount() && $doctor && !empty($doctor['photo'])) {
    $photoFile = realpath(__DIR__ . '/../' . $doctor['photo']);
    $uploadDir = realpath(__DIR__ . '/../uploads/doctors');
    if ($photoFile && $uploadDir && strpos($photoFile, $uploadDir) === 0 && is_file($photoFile)) {
        unlink($photoFile);
    }
}

set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Doktor silindi.' : 'Doktor bulunamadi.');
redirect('doctors.php');
