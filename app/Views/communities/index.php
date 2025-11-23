<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: var(--spacing-lg);">
            <h2>Communities</h2>
            <a href="<?= BASE_URL ?>/communities/create" class="btn btn-primary">Create Community</a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: var(--spacing-md);">
            <?php foreach ($communities as $comm): ?>
                <div class="card" style="padding: var(--spacing-lg);">
                    <div style="display: flex; align-items: center; gap: var(--spacing-md); margin-bottom: var(--spacing-md);">
                        <div style="width: 50px; height: 50px; background: #e2e8f0; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--text-secondary);">
                            c/
                        </div>
                        <div>
                            <h3 style="font-size: 1.1rem;"><a href="<?= BASE_URL ?>/c/<?= htmlspecialchars($comm['name']) ?>">c/<?= htmlspecialchars($comm['name']) ?></a></h3>
                            <div style="font-size: 0.875rem; color: var(--text-secondary);"><?= $comm['member_count'] ?> Members</div>
                        </div>
                    </div>
                    <p style="color: var(--text-secondary); font-size: 0.9rem; margin-bottom: var(--spacing-md);">
                        <?= htmlspecialchars(substr($comm['description'], 0, 100)) ?>...
                    </p>
                    <a href="<?= BASE_URL ?>/c/<?= htmlspecialchars($comm['name']) ?>" class="btn btn-outline" style="width: 100%;">Visit</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
