<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('patient');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('appointments.php');
}

$appointmentId = (int) ($_POST['appointment_id'] ?? 0);
$stmt = $pdo->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND user_id = ? AND status IN ('pending', 'approved', 'active')");
$stmt->execute([$appointmentId, current_user()['id']]);

set_flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Randevu iptal edildi.' : 'Randevu iptal edilemedi.');
redirect('appointments.php');
