<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/database.php';
require_role('patient');

$userId = current_user()['id'];
$errors = [];

$stmt = $pdo->prepare('SELECT id, name, email, phone, birth_date, password_hash FROM users WHERE id = ? AND role = ? LIMIT 1');
$stmt->execute([$userId, 'patient']);
$profile = $stmt->fetch();

if (!$profile) {
    set_flash('error', 'Profil bilgisi bulunamadi.');
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $birthDate = trim($_POST['birth_date'] ?? '');

        if ($name === '') {
            $errors[] = 'Ad soyad zorunludur.';
        }
        if ($phone !== '' && strlen($phone) > 40) {
            $errors[] = 'Telefon numarasi en fazla 40 karakter olabilir.';
        }
        if ($birthDate !== '') {
            $parsedDate = DateTime::createFromFormat('Y-m-d', $birthDate);
            if (!$parsedDate || $parsedDate->format('Y-m-d') !== $birthDate) {
                $errors[] = 'Gecerli bir dogum tarihi giriniz.';
            } elseif (strtotime($birthDate) > strtotime(date('Y-m-d'))) {
                $errors[] = 'Dogum tarihi gelecekte olamaz.';
            }
        }

        if (!$errors) {
            $update = $pdo->prepare('UPDATE users SET name = ?, phone = ?, birth_date = ? WHERE id = ? AND role = ?');
            $update->execute([$name, $phone !== '' ? $phone : null, $birthDate !== '' ? $birthDate : null, $userId, 'patient']);

            $_SESSION['user']['name'] = $name;
            set_flash('success', 'Profil bilgileriniz guncellendi.');
            redirect('profile.php');
        }
    } elseif ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $newPasswordConfirm = $_POST['new_password_confirm'] ?? '';

        $passwordOk = password_verify($currentPassword, $profile['password_hash']);
        $legacyPasswordOk = hash_equals($profile['password_hash'], $currentPassword);

        if (!$passwordOk && !$legacyPasswordOk) {
            $errors[] = 'Mevcut sifre hatali.';
        }
        if (strlen($newPassword) < 6) {
            $errors[] = 'Yeni sifre en az 6 karakter olmalidir.';
        }
        if ($newPassword !== $newPasswordConfirm) {
            $errors[] = 'Yeni sifreler eslesmiyor.';
        }

        if (!$errors) {
            $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ? AND role = ?');
            $update->execute([$newHash, $userId, 'patient']);

            set_flash('success', 'Sifreniz guncellendi.');
            redirect('profile.php');
        }
    }
}

$pageTitle = 'Profilim';
$basePath = '..';
require_once __DIR__ . '/../includes/header.php';
?>
<h1>Profilim</h1>
<p class="muted">Hesap bilgilerinizi ve sifrenizi buradan guncelleyebilirsiniz.</p>

<?php foreach ($errors as $error): ?>
    <div class="alert alert-error"><?= e($error) ?></div>
<?php endforeach; ?>

<div class="profile-grid">
    <section class="panel">
        <h2>Profil Bilgileri</h2>
        <form method="post">
            <input type="hidden" name="action" value="update_profile">
            <label>Ad Soyad
                <input type="text" name="name" value="<?= e($_POST['name'] ?? $profile['name']) ?>" required>
            </label>
            <label>E-posta
                <input type="email" value="<?= e($profile['email']) ?>" disabled>
            </label>
            <label>Telefon
                <input type="tel" name="phone" value="<?= e($_POST['phone'] ?? ($profile['phone'] ?? '')) ?>" maxlength="40">
            </label>
            <label>Dogum Tarihi
                <input type="date" name="birth_date" max="<?= date('Y-m-d') ?>" value="<?= e($_POST['birth_date'] ?? ($profile['birth_date'] ?? '')) ?>">
            </label>
            <button type="submit">Bilgileri Guncelle</button>
        </form>
    </section>

    <section class="panel">
        <h2>Sifre Degistir</h2>
        <form method="post">
            <input type="hidden" name="action" value="change_password">
            <label>Mevcut Sifre
                <input type="password" name="current_password" required>
            </label>
            <label>Yeni Sifre
                <input type="password" name="new_password" minlength="6" required>
            </label>
            <label>Yeni Sifre Tekrar
                <input type="password" name="new_password_confirm" minlength="6" required>
            </label>
            <button type="submit">Sifreyi Guncelle</button>
        </form>
    </section>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
