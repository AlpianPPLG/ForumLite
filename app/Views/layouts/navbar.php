<nav class="navbar">
    <div class="container navbar-content">
        <a href="<?= BASE_URL ?>/" class="brand">ForumLite</a>
        <div class="nav-links">
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="<?= BASE_URL ?>/feed" class="nav-link" style="font-weight: 700;">Feed</a>
                <a href="<?= BASE_URL ?>/communities" class="nav-link">Communities</a>
                <a href="<?= BASE_URL ?>/notifications" class="nav-link">
                    Notifications <span id="notif-badge" style="background: var(--danger-color); color: white; border-radius: 50%; padding: 2px 6px; font-size: 0.7rem; display: none;">0</span>
                </a>
                <a href="<?= BASE_URL ?>/messages" class="nav-link">Messages</a>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'ADMIN'): ?>
                    <a href="<?= BASE_URL ?>/admin" class="nav-link" style="color: var(--danger-color);">Admin</a>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>/profile" class="nav-link">Hello, <?= htmlspecialchars($_SESSION['username']) ?></a>
                <a href="<?= BASE_URL ?>/logout" class="btn btn-outline">Logout</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>/login" class="nav-link">Login</a>
                <a href="<?= BASE_URL ?>/register" class="btn btn-primary">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
