<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/books.php';

requireLogin();
$id = $_GET['id'] ?? null;
$book = getBookById($id);
if (!$book) die('Book not found');

$error = null;
if (isPost()) {
    try {
        updateBook($id, $_POST, $_FILES['image'] ?? null);
        header('Location: ' . BASE_URL . 'books/index.php?updated=1');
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
    <title>Edit Book - MyBook</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="container" style="padding:28px 18px;">
        <div style="max-width:760px;margin:0 auto;">
            <div class="card">
                <h2 style="margin:0 0 8px 0">Edit: <?php echo htmlspecialchars($book['title']) ?></h2>

                <?php if ($error): ?><div style="background:#ffe7e7;color:#b11;padding:10px;border-radius:8px;margin-bottom:8px"><?php echo htmlspecialchars($error) ?></div><?php endif; ?>

                <form method="post" enctype="multipart/form-data">
                    <label>Judul</label>
                    <input class="input" name="title" value="<?php echo htmlspecialchars($book['title']) ?>" required>

                    <label style="margin-top:8px">Penulis</label>
                    <input class="input" name="author" value="<?php echo htmlspecialchars($book['author']) ?>" required>

                    <label style="margin-top:8px">Stok</label>
                    <input class="input" name="stock" type="number" value="<?php echo htmlspecialchars($book['stock']) ?>">

                    <label style="margin-top:8px">Deskripsi</label>
                    <textarea class="input" name="description" rows="5"><?php echo htmlspecialchars($book['description']) ?></textarea>

                    <?php if ($book['image']): ?>
                        <div style="margin-top:8px"><img src="<?php echo BASE_URL . 'uploads/' . $book['image'] ?>" style="max-width:160px;border-radius:8px"></div>
                    <?php endif; ?>

                    <label style="margin-top:8px">Ganti Cover (opsional)</label>
                    <input class="input" type="file" name="image" accept="image/*">

                    <div style="display:flex;gap:8px;justify-content:flex-end;margin-top:12px">
                        <a class="btn" href="index.php">Batal</a>
                        <button class="btn btn-cta" type="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>