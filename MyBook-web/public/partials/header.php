<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<header class="site-header">
    <div class="inner">
        <a class="brand" href="<?php echo BASE_URL ?>index.php">
            <span class="logo">MB</span>
            <span>MyBook</span>
        </a>

        <nav class="nav">
            <a href="<?php echo BASE_URL ?>index.php">Home</a>
            <a href="<?php echo BASE_URL ?>books/index.php">Books</a>
            <?php if (isset($_SESSION['user'])): ?>
                <a href="<?php echo BASE_URL ?>profile.php">Hi, <?php echo htmlspecialchars($_SESSION['user']['name'] ?? $_SESSION['user']['username']) ?></a>
                <a href="<?php echo BASE_URL ?>logout.php" class="primary">Logout</a>
            <?php else: ?>
                <a href="<?php echo BASE_URL ?>login.php">Login</a>
                <a href="<?php echo BASE_URL ?>register.php" class="primary">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>