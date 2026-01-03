<?php
// public/profile.php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/auth.php';
require_once __DIR__ . '/../app/users.php';

requireLogin();
$user = getUserById($_SESSION['user']['id']);

if (isPost()) {
    // sanitize server-side done in updateUserProfile; then redirect to show toast
    updateUserProfile($user['id'], $_POST);
    header('Location: profile.php?updated=1');
    exit;
}
?>
<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <title>Profile - MyBook</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <main class="site-main container" style="padding:28px 18px;">
        <div style="max-width:920px;margin:0 auto;">
            <div style="display:flex;gap:20px;align-items:flex-start;flex-wrap:wrap;">
                <!-- Profile card -->
                <div class="card" style="flex:0 0 320px;">
                    <div style="display:flex;gap:14px;align-items:center;">
                        <div class="logo" style="width:64px;height:64px;border-radius:12px;font-size:20px;">
                            <?php echo strtoupper(substr($user['name'] ?? 'U', 0, 2)); ?>
                        </div>
                        <div>
                            <h3 style="margin:0"><?php echo htmlspecialchars($user['name']); ?></h3>
                            <p class="meta" style="margin:4px 0 0;"><?php echo htmlspecialchars($user['email']); ?></p>
                            <p class="meta" style="margin:4px 0 0;">Member since: <?php echo htmlspecialchars($user['created_at'] ?? '-'); ?></p>
                        </div>
                    </div>

                    <hr style="border:none;height:1px;background:#f1f4f3;margin:12px 0;border-radius:4px;">

                    <div style="font-size:14px;color:var(--muted)">
                        <p style="margin:0 0 8px;">Informasi Akun</p>
                        <p style="margin:0"><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
                        <p style="margin:6px 0 0"><strong>University:</strong> <?php echo htmlspecialchars($user['university'] ?? '-'); ?></p>
                    </div>
                </div>

                <!-- Edit form -->
                <div style="flex:1 1 520px;">
                    <div class="card">
                        <h3 style="margin-top:0">Edit Profile</h3>
                        <form method="post" class="profile-form" style="display:flex;flex-direction:column;gap:12px;">
                            <label>
                                <div style="font-weight:700;margin-bottom:6px;">Name</div>
                                <input class="input" type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>">
                            </label>

                            <label>
                                <div style="font-weight:700;margin-bottom:6px;">Phone</div>
                                <input class="input" type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>">
                            </label>

                            <label>
                                <div style="font-weight:700;margin-bottom:6px;">Address</div>
                                <input class="input" type="text" name="address" value="<?php echo htmlspecialchars($user['address']); ?>">
                            </label>

                            <div style="display:flex;gap:12px;">
                                <label style="flex:1">
                                    <div style="font-weight:700;margin-bottom:6px;">Gender</div>
                                    <select class="input" name="gender">
                                        <option value="">Select</option>
                                        <option value="L" <?php if ($user['gender'] == 'L') echo 'selected'; ?>>L</option>
                                        <option value="P" <?php if ($user['gender'] == 'P') echo 'selected'; ?>>P</option>
                                    </select>
                                </label>

                                <label style="flex:2">
                                    <div style="font-weight:700;margin-bottom:6px;">University</div>
                                    <input class="input" type="text" name="university" value="<?php echo htmlspecialchars($user['university']); ?>">
                                </label>
                            </div>

                            <div style="display:flex;justify-content:flex-end;margin-top:6px;">
                                <button class="btn btn-cta" type="submit">Update Profile</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="<?php echo BASE_URL ?>assets/js/main.js"></script>
</body>

</html>