<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (is_logged_in()) {
    redirect(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'patient/dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    $passwordOk = $user && password_verify($password, $user['password_hash']);
    $legacyPasswordOk = $user && hash_equals($user['password_hash'], $password);

    if ($passwordOk || $legacyPasswordOk) {
        if ($legacyPasswordOk) {
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
            $update->execute([$newHash, $user['id']]);
        }

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'patient/dashboard.php');
    }

    $error = 'E-posta veya sifre hatali.';
}

$pageTitle = 'Giris Yap';
$basePath = '.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <h1>Giris Yap</h1>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>E-posta
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
        </label>
        <label>Sifre
            <input type="password" name="password" required>
        </label>
        <button type="submit">Giris Yap</button>
    </form>
    <p class="muted">Demo admin: admin@hospital.test / admin123</p>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
