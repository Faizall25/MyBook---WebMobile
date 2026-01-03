<?php
require_once __DIR__ . '/../app/config.php';
require_once __DIR__ . '/../app/books.php';
if (session_status() === PHP_SESSION_NONE) session_start();
$books = getAllBooks();
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>MyBook - Home</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
    <style>
        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 18px;
        }

        .hero {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 18px;
        }

        .card {
            background: var(--card, #fff);
            padding: 12px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            position: relative;
        }

        .menu-toggle {
            position: absolute;
            top: 10px;
            right: 10px;
            background: transparent;
            border: none;
            font-size: 18px;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
        }

        .menu {
            position: absolute;
            top: 40px;
            right: 10px;
            display: none;
            background: var(--card, #fff);
            min-width: 140px;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            z-index: 20;
        }

        .menu a,
        .menu button {
            display: block;
            padding: 8px 12px;
            text-decoration: none;
            color: inherit;
            background: transparent;
            border: none;
            text-align: left;
            width: 100%;
        }

        .cover img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/partials/header.php'; ?>

    <div class="container">
        <div class="hero">
            <div>
                <h1>Perpustakaan MyBook</h1>
                <p>Temukan buku menarik — koleksi terbaik kami disusun rapi untuk Anda.</p>
            </div>
            <div>
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="<?php echo BASE_URL ?>books/create.php" class="btn btn-cta">Tambah Buku</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL ?>login.php" class="btn btn-cta">Login untuk tambah</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid">
            <?php if (empty($books)): ?>
                <div class="card">
                    <p>Tidak ada buku.</p>
                </div>
                <?php else: foreach ($books as $b): ?>
                    <div class="card" data-id="<?php echo (int)$b['id']; ?>">
                        <button class="menu-toggle" title="Menu">⋯</button>
                        <div class="menu" aria-hidden="true">
                            <?php if (isset($_SESSION['user'])): ?>
                                <a href="<?php echo BASE_URL ?>books/edit.php?id=<?php echo $b['id'] ?>">Edit</a>
                                <button class="menu-delete" data-id="<?php echo (int)$b['id']; ?>">Delete</button>
                            <?php else: ?>
                                <a href="<?php echo BASE_URL ?>login.php">Login to edit</a>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL ?>books/detail.php?id=<?php echo $b['id'] ?>">Lihat Detail</a>
                        </div>

                        <a href="<?php echo BASE_URL ?>books/detail.php?id=<?php echo $b['id'] ?>" style="text-decoration:none;color:inherit">
                            <div class="cover">
                                <?php if (!empty($b['image'])): ?>
                                    <img src="<?php echo BASE_URL ?>uploads/<?php echo htmlspecialchars($b['image']) ?>" alt="<?php echo htmlspecialchars($b['title']) ?>">
                                <?php else: ?>
                                    <div style="padding:14px;color:var(--muted)">No cover</div>
                                <?php endif; ?>
                            </div>

                            <h3><?php echo htmlspecialchars($b['title']) ?></h3>
                            <p class="meta"><?php echo htmlspecialchars($b['author']) ?> • Stock: <?php echo (int)$b['stock'] ?></p>
                            <p style="color:var(--muted);font-size:13px"><?php echo htmlspecialchars(mb_strimwidth($b['description'] ?? '-', 0, 90, '...')) ?></p>
                        </a>
                    </div>
            <?php endforeach;
            endif; ?>
        </div>
    </div>

    <!-- Hidden delete form -->
    <form id="deleteForm" method="post" action="<?php echo BASE_URL ?>books/delete.php" style="display:none">
        <input type="hidden" name="id" id="delete_id">
    </form>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.card').forEach(function(card) {
                const toggle = card.querySelector('.menu-toggle');
                const menu = card.querySelector('.menu');

                if (!toggle || !menu) return;

                toggle.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                    // close other menus
                    document.querySelectorAll('.menu').forEach(m => {
                        if (m !== menu) m.style.display = 'none';
                    });
                    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
                });

                const del = card.querySelector('.menu-delete');
                if (del) {
                    del.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const id = this.getAttribute('data-id');
                        if (!confirm('Hapus buku?')) return;
                        document.getElementById('delete_id').value = id;
                        document.getElementById('deleteForm').submit();
                    });
                }

                // hide menu when clicking links inside
                card.querySelectorAll('a').forEach(a => {
                    a.addEventListener('click', function() {
                        menu.style.display = 'none';
                    });
                });
            });

            document.addEventListener('click', function() {
                document.querySelectorAll('.menu').forEach(function(menu) {
                    menu.style.display = 'none';
                });
            });

            document.querySelectorAll('.menu').forEach(function(menu) {
                menu.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                });
            });
        });
    </script>
</body>

</html>