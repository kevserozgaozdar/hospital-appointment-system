<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/config/database.php';

if (is_logged_in()) {
    redirect(current_user()['role'] === 'admin' ? 'admin/dashboard.php' : 'patient/dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $passwordConfirm = $_POST['password_confirm'] ?? '';

    if ($name === '') {
        $errors[] = 'Ad soyad zorunludur.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Gecerli bir e-posta giriniz.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Sifre en az 6 karakter olmalidir.';
    }
    if ($password !== $passwordConfirm) {
        $errors[] = 'Sifreler eslesmiyor.';
    }

    if (!$errors) {
        $check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $check->execute([$email]);

        if ($check->fetch()) {
            $errors[] = 'Bu e-posta zaten kayitli.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'patient']);
            set_flash('success', 'Kayit basarili. Giris yapabilirsiniz.');
            redirect('login.php');
        }
    }
}

$pageTitle = 'Kayit Ol';
$basePath = '.';
require_once __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <h1>Kayit Ol</h1>
    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>
    <form method="post">
        <label>Ad Soyad
            <input type="text" name="name" value="<?= e($_POST['name'] ?? '') ?>" required>
        </label>
        <label>E-posta
            <input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required>
        </label>
        <label>Sifre
            <input type="password" name="password" minlength="6" required>
        </label>
        <label>Sifre Tekrar
            <input type="password" name="password_confirm" minlength="6" required>
        </label>
        <button type="submit">Kayit Ol</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
