<?php
// public/login.php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/users.php';
require_once __DIR__ . '/../app/auth.php';

// ensure session
if (session_status() === PHP_SESSION_NONE) session_start();

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
}

$error = '';
$old = [];
if (isPost()) {
    // CSRF check
    if (empty($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = 'Invalid request.';
    } else {
        $old = $_POST;
        $user = findUserByUsernameOrEmail($_POST['username'] ?? '');
        if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
            loginAfterAuth($user);
            redirect('index.php');
        } else {
            $error = 'Invalid credentials';
        }
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login - MyBook</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <main class="container" style="padding:40px 18px;">
        <div style="max-width:520px;margin:0 auto;background:var(--card);padding:24px;border-radius:12px;box-shadow:var(--shadow)">
            <h2 style="margin:0 0 6px 0">Login ke MyBook</h2>
            <p style="margin:0 0 12px 0;color:var(--muted)">Masuk untuk mengelola buku Anda atau menambahkan koleksi baru.</p>

            <?php if ($error): ?>
                <div style="background:#ffe7e7;color:#b11; padding:10px;border-radius:8px;margin-bottom:12px;">
                    <?php echo htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] ?>">

                <div style="margin-top:10px">
                    <input class="input" name="username" placeholder="Username atau Email" value="<?php echo htmlspecialchars($old['username'] ?? '') ?>" required>
                </div>

                <div style="margin-top:10px">
                    <input class="input" name="password" type="password" placeholder="Password" required>
                </div>

                <div style="margin-top:14px;display:flex;gap:8px;justify-content:flex-end">
                    <button type="submit" class="btn btn-cta">Login</button>
                </div>
            </form>

            <p style="margin-top:12px;color:var(--muted);font-size:14px">
                Belum punya akun? <a href="<?php echo BASE_URL ?>register.php">Daftar sekarang</a>
            </p>
        </div>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>