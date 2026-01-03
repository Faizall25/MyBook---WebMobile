<?php
require_once __DIR__ . '/../../app/config.php';
require_once __DIR__ . '/../../app/books.php';
require_once __DIR__ . '/../../app/auth.php';

// Pastikan session started
if (session_status() === PHP_SESSION_NONE) session_start();

$books = getAllBooks();
?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Books - MyBook</title>
    <link rel="stylesheet" href="<?php echo BASE_URL ?>assets/css/style.css">
    <style>
        /* small extra layout for cards */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 18px;
        }

        .card {
            background: var(--card, #fff);
            border-radius: 12px;
            padding: 14px;
            box-shadow: var(--shadow, 0 2px 8px rgba(0, 0, 0, 0.06));
            position: relative;
            min-height: 280px;
            overflow: hidden;
        }

        .card .meta {
            font-size: 13px;
            color: var(--muted, #666);
            margin-top: 8px;
        }

        .menu-trigger {
            position: absolute;
            top: 12px;
            right: 12px;
            cursor: pointer;
            padding: 6px;
            border-radius: 6px;
            background: transparent;
            border: none;
            font-size: 18px;
            line-height: 1;
        }

        .menu {
            position: absolute;
            top: 40px;
            right: 12px;
            background: var(--card, #fff);
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
            padding: 8px 0;
            min-width: 140px;
            display: none;
            z-index: 30;
        }

        .menu a,
        .menu button {
            display: block;
            padding: 8px 14px;
            text-decoration: none;
            color: inherit;
            font-size: 14px;
            border: none;
            background: transparent;
            text-align: left;
            width: 100%;
        }

        .menu a:hover,
        .menu button:hover {
            background: rgba(0, 0, 0, 0.03);
        }

        .cover img.img-thumb {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 8px;
            background: #f3f3f3;
        }

        .excerpt {
            color: var(--muted, #666);
            margin-top: 8px;
            font-size: 13px;
        }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 12px;
        }

        .btn {
            padding: 8px 10px;
            border-radius: 6px;
            text-decoration: none;
            background: transparent;
            border: 1px solid #ddd;
            color: inherit;
        }

        .btn-cta {
            background: #0b74de;
            color: #fff;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <?php include __DIR__ . '/../partials/header.php'; ?>

    <main class="site-main container" style="padding:28px 18px;">
        <div class="hero" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
            <div class="hero-left">
                <h1>Perpustakaan MyBook</h1>
                <p>Temukan buku menarik — koleksi terbaik kami disusun rapi untuk Anda.</p>
            </div>
            <div class="hero-right">
                <?php if (isset($_SESSION['user'])): ?>
                    <a href="<?php echo BASE_URL ?>books/create.php" class="btn btn-cta">Tambah Buku</a>
                <?php else: ?>
                    <a href="<?php echo BASE_URL ?>login.php" class="btn btn-cta">Login untuk tambah</a>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($books)): ?>
            <p>Tidak ada buku.</p>
        <?php else: ?>
            <div class="grid" id="booksGrid">
                <?php foreach ($books as $b): ?>
                    <div class="card" data-id="<?php echo (int)$b['id']; ?>">
                        <!-- three-dot trigger -->
                        <button class="menu-trigger" aria-expanded="false" aria-haspopup="true" title="Menu">⋯</button>

                        <div class="menu" aria-hidden="true">
                            <?php if (isset($_SESSION['user'])): ?>
                                <a href="<?php echo BASE_URL ?>books/edit.php?id=<?php echo $b['id'] ?>">Edit</a>
                                <button class="menu-delete" data-id="<?php echo (int)$b['id']; ?>">Hapus</button>
                            <?php else: ?>
                                <a href="<?php echo BASE_URL ?>login.php">Login untuk mengelola</a>
                            <?php endif; ?>
                            <a href="<?php echo BASE_URL ?>books/detail.php?id=<?php echo $b['id'] ?>">Lihat</a>
                        </div>

                        <a href="<?php echo BASE_URL ?>books/detail.php?id=<?php echo $b['id'] ?>" style="text-decoration:none;color:inherit">
                            <div class="cover">
                                <?php if (!empty($b['image'])): ?>
                                    <img class="img-thumb" src="<?php echo BASE_URL . 'uploads/' . htmlspecialchars($b['image']); ?>" alt="<?php echo htmlspecialchars($b['title']); ?>">
                                <?php else: ?>
                                    <div style="padding:30px;color:var(--muted)">No image</div>
                                <?php endif; ?>
                            </div>

                            <h3 style="margin-top:10px;"><?php echo htmlspecialchars($b['title']); ?></h3>
                            <p class="meta"><?php echo htmlspecialchars($b['author']); ?> • Stock: <?php echo (int)$b['stock']; ?></p>
                            <p class="excerpt"><?php echo htmlspecialchars(mb_strimwidth($b['description'] ?? '-', 0, 110, '...')); ?></p>
                        </a>

                        <div class="actions">
                            <div class="left">
                                <a href="<?php echo BASE_URL ?>books/detail.php?id=<?php echo $b['id'] ?>" class="btn">Lihat</a>
                            </div>
                            <div class="right">
                                <!-- could add extra actions -->
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <?php include __DIR__ . '/../partials/footer.php'; ?>

    <!-- Hidden Delete form (POST) -->
    <form id="deleteForm" method="post" action="<?php echo BASE_URL ?>books/delete.php" style="display:none">
        <input type="hidden" name="id" id="delete_id">
        <?php
        // CSRF token optional - if you use one in backend, render it here:
        // echo '<input type="hidden" name="csrf_token" value="'.htmlspecialchars($_SESSION['csrf_token'] ?? '').'">';
        ?>
    </form>

    <script>
        // Toggle per-card menu and handle delete via the hidden form
        document.addEventListener('DOMContentLoaded', function() {
            // open/close menu when trigger clicked
            document.querySelectorAll('.card').forEach(function(card) {
                const trigger = card.querySelector('.menu-trigger');
                const menu = card.querySelector('.menu');

                if (!trigger || !menu) return;

                trigger.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                    const expanded = trigger.getAttribute('aria-expanded') === 'true';
                    // close any other open menus
                    document.querySelectorAll('.menu').forEach(m => {
                        if (m !== menu) {
                            m.style.display = 'none';
                            const t = m.parentElement.querySelector('.menu-trigger');
                            if (t) t.setAttribute('aria-expanded', 'false');
                            m.setAttribute('aria-hidden', 'true');
                        }
                    });

                    if (expanded) {
                        menu.style.display = 'none';
                        trigger.setAttribute('aria-expanded', 'false');
                        menu.setAttribute('aria-hidden', 'true');
                    } else {
                        menu.style.display = 'block';
                        trigger.setAttribute('aria-expanded', 'true');
                        menu.setAttribute('aria-hidden', 'false');
                    }
                });

                // delete button inside menu
                const delBtn = card.querySelector('.menu-delete');
                if (delBtn) {
                    delBtn.addEventListener('click', function(e) {
                        e.stopPropagation();
                        const id = this.getAttribute('data-id');
                        if (!id) return;
                        if (!confirm('Hapus buku ini?')) return;
                        const f = document.getElementById('deleteForm');
                        document.getElementById('delete_id').value = id;
                        f.submit();
                    });
                }

                // close menu when clicking inside card link (to allow navigation)
                card.querySelectorAll('a').forEach(a => {
                    a.addEventListener('click', function() {
                        // ensure menu hidden
                        menu.style.display = 'none';
                        trigger.setAttribute('aria-expanded', 'false');
                        menu.setAttribute('aria-hidden', 'true');
                    });
                });
            });

            // close when clicking outside
            document.addEventListener('click', function() {
                document.querySelectorAll('.menu').forEach(function(menu) {
                    menu.style.display = 'none';
                    menu.setAttribute('aria-hidden', 'true');
                    const tr = menu.parentElement.querySelector('.menu-trigger');
                    if (tr) tr.setAttribute('aria-expanded', 'false');
                });
            });

            // prevent closing when clicking inside the menu
            document.querySelectorAll('.menu').forEach(function(menu) {
                menu.addEventListener('click', function(ev) {
                    ev.stopPropagation();
                });
            });
        });
    </script>
</body>

</html>