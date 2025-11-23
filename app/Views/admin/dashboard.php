<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <div class="container">
        <div style="margin-bottom: var(--spacing-xl);">
            <h1>Admin Dashboard</h1>
            <p style="color: var(--text-secondary);">Manage your community</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= $total_users ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $total_topics ?></div>
                <div class="stat-label">Total Topics</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color: var(--success-color);">Good</div>
                <div class="stat-label">System Health</div>
            </div>
        </div>

        <div class="card">
            <h2 style="margin-bottom: var(--spacing-lg);">Recent Topics (Moderation Queue)</h2>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid var(--border-color);">
                        <th style="padding: var(--spacing-sm);">Title</th>
                        <th style="padding: var(--spacing-sm);">Author</th>
                        <th style="padding: var(--spacing-sm);">Date</th>
                        <th style="padding: var(--spacing-sm);">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_topics as $topic): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: var(--spacing-md) var(--spacing-sm);">
                                <a href="<?= BASE_URL ?>/topic/<?= $topic['id'] ?>" style="font-weight: 600;"><?= htmlspecialchars($topic['title']) ?></a>
                            </td>
                            <td style="padding: var(--spacing-md) var(--spacing-sm);"><?= htmlspecialchars($topic['username']) ?></td>
                            <td style="padding: var(--spacing-md) var(--spacing-sm);"><?= date('M d', strtotime($topic['created_at'])) ?></td>
                            <td style="padding: var(--spacing-md) var(--spacing-sm);">
                                <button class="btn btn-outline" style="padding: 4px 8px; font-size: 0.75rem; color: var(--danger-color); border-color: var(--danger-color);">Delete</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
