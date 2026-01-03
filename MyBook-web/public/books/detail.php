<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/books.php';

$id = $_GET['id'] ?? null;
$book = getBookById($id);
if (!$book) die('Book not found');
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title><?php echo htmlspecialchars($book['title']) ?> - MyBook</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="container" style="padding:28px 18px;">
        <div style="max-width:900px;margin:0 auto;">
            <div class="card" style="display:flex;gap:18px;align-items:flex-start">
                <div style="flex:0 0 260px">
                    <?php if ($book['image']): ?>
                        <img src="<?php echo BASE_URL . 'uploads/' . $book['image'] ?>" style="width:100%;border-radius:8px;object-fit:cover">
                    <?php else: ?>
                        <div style="width:100%;height:360px;background:#f3f3f3;border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--muted)">No Cover</div>
                    <?php endif; ?>
                </div>

                <div style="flex:1">
                    <h1 style="margin:0 0 6px 0"><?php echo htmlspecialchars($book['title']) ?></h1>
                    <div style="color:var(--muted);margin-bottom:12px">Penulis: <?php echo htmlspecialchars($book['author']) ?> · Stok: <?php echo htmlspecialchars($book['stock']) ?></div>
                    <p style="white-space:pre-line;line-height:1.6"><?php echo nl2br(htmlspecialchars($book['description'])) ?></p>

                    <div style="margin-top:18px">
                        <a class="btn" href="index.php">Kembali</a>
                        <?php if (isset($_SESSION['user'])): ?>
                            <a class="btn" href="edit.php?id=<?php echo $book['id'] ?>">Edit</a>
                            <a class="btn" href="#" onclick="if(confirm('Hapus buku?')) { document.getElementById('del').submit(); } return false;" style="color:crimson">Hapus</a>
                            <form id="del" method="post" action="delete.php" style="display:none"><input type="hidden" name="id" value="<?php echo $book['id'] ?>"></form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>
</body>

</html>