<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/books.php';

requireLogin();

$error = null;
$success = null;
if (isPost()) {
    try {
        createBook($_POST, $_FILES['image'] ?? null);
        // redirect with created flag for toast
        header('Location: ' . BASE_URL . 'books/index.php?created=1');
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Create Book - MyBook</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="container" style="padding:28px 18px;">
        <div style="max-width:760px;margin:0 auto;">
            <div class="card">
                <h2 style="margin:0 0 8px 0">Tambah Buku Baru</h2>
                <?php if ($error): ?><div style="background:#ffe7e7;color:#b11;padding:10px;border-radius:8px;margin-bottom:8px"><?php echo htmlspecialchars($error) ?></div><?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <label>Judul</label>
                    <input class="input" name="title" required>

                    <label style="margin-top:8px">Penulis</label>
                    <input class="input" name="author" required>

                    <label style="margin-top:8px">Stok</label>
                    <input class="input" name="stock" type="number" value="0">

                    <label style="margin-top:8px">Deskripsi</label>
                    <textarea class="input" name="description" rows="5"></textarea>

                    <label style="margin-top:8px">Cover (jpg/png)</label>
                    <input class="input" type="file" name="image" accept="image/*">

                    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
                        <a class="btn" href="index.php">Batal</a>
                        <button class="btn btn-cta" type="submit">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>