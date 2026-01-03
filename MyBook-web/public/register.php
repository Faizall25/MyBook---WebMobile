<?php
// public/register.php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/users.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

$errors = [];
$old = [];
if (isPost()) {
    // Basic CSRF check
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = 'Invalid request.';
    }

    $required = ['name', 'username', 'email', 'password'];
    foreach ($required as $r) {
        if (empty($_POST[$r])) $errors[] = ucfirst($r) . ' is required';
    }

    // validations
    if (!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format';
    }
    if (!empty($_POST['password']) && strlen($_POST['password']) < 6) {
        $errors[] = 'Password must be at least 6 characters';
    }

    $old = $_POST;
    if (empty($errors)) {
        try {
            // registerUser returns boolean based on your implementation
            registerUser($_POST);
            // regenerate token and redirect to login
            $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
            redirect('login.php');
        } catch (PDOException $e) {
            if (strpos($e->getMessage(), 'users.username') !== false) {
                $errors[] = 'Username already taken';
            } elseif (strpos($e->getMessage(), 'users.email') !== false) {
                $errors[] = 'Email already registered';
            } else {
                $errors[] = 'Registration failed: ' . $e->getMessage();
            }
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register - MyBook</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <main class="container" style="padding:40px 18px;">
        <div style="max-width:640px;margin:0 auto;background:var(--card);padding:22px;border-radius:12px;box-shadow:var(--shadow)">
            <h2 style="margin:0 0 6px 0">Daftar Akun MyBook</h2>
            <p style="margin:0 0 12px 0;color:var(--muted)">Buat akun untuk menambah dan mengelola koleksi buku.</p>

            <?php if (!empty($errors)): ?>
                <div style="background:#fff4e5;color:#8a4b00;padding:10px;border-radius:8px;margin-bottom:12px">
                    <ul style="margin:0;padding-left:18px">
                        <?php foreach ($errors as $err): ?>
                            <li><?php echo htmlspecialchars($err) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?>">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                    <input class="input" name="name" placeholder="Nama lengkap" value="<?php echo htmlspecialchars($old['name'] ?? '') ?>" required>
                    <input class="input" name="username" placeholder="Username" value="<?php echo htmlspecialchars($old['username'] ?? '') ?>" required>
                </div>

                <div style="margin-top:10px">
                    <input class="input" name="email" type="email" placeholder="Email" value="<?php echo htmlspecialchars($old['email'] ?? '') ?>" required>
                </div>

                <div style="margin-top:10px">
                    <input class="input" name="password" type="password" placeholder="Password (min 6 karakter)" required>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:10px">
                    <input class="input" name="phone" placeholder="Phone" value="<?php echo htmlspecialchars($old['phone'] ?? '') ?>">
                    <select class="input" name="gender">
                        <option value="">Pilih gender</option>
                        <option value="L" <?php if (($old['gender'] ?? '') == 'L') echo 'selected' ?>>L</option>
                        <option value="P" <?php if (($old['gender'] ?? '') == 'P') echo 'selected' ?>>P</option>
                    </select>
                </div>

                <div style="margin-top:10px">
                    <input class="input" name="university" placeholder="University" value="<?php echo htmlspecialchars($old['university'] ?? '') ?>">
                </div>

                <div style="margin-top:10px">
                    <input class="input" name="address" placeholder="Address" value="<?php echo htmlspecialchars($old['address'] ?? '') ?>">
                </div>

                <div style="margin-top:14px;display:flex;gap:8px;justify-content:flex-end">
                    <a class="btn" href="<?php echo BASE_URL ?>login.php">Kembali</a>
                    <button type="submit" class="btn btn-cta">Daftar</button>
                </div>
            </form>
        </div>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>