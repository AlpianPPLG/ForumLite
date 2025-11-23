<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2 style="margin-bottom: var(--spacing-lg);">Notifications</h2>
            
            <?php if (empty($notifications)): ?>
                <p style="color: var(--text-secondary); text-align: center; padding: var(--spacing-xl);">No notifications yet.</p>
            <?php else: ?>
                <div class="topic-list">
                    <?php foreach ($notifications as $notif): ?>
                        <div style="padding: var(--spacing-md); border-bottom: 1px solid var(--border-color); display: flex; gap: var(--spacing-md); align-items: center; <?= !$notif['is_read'] ? 'background: #f0f9ff;' : '' ?>">
                            <div style="width: 40px; height: 40px; background: #e2e8f0; border-radius: 50%; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                <?php if (!empty($notif['actor_avatar']) && $notif['actor_avatar'] !== 'default.png'): ?>
                                    <img src="<?= BASE_URL ?>/uploads/avatars/<?= htmlspecialchars($notif['actor_avatar']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                <?php else: ?>
                                    <span style="font-weight: 700; color: var(--text-secondary);"><?= strtoupper(substr($notif['actor_name'], 0, 1)) ?></span>
                                <?php endif; ?>
                            </div>
                            
                            <div style="flex: 1;">
                                <div>
                                    <strong><?= htmlspecialchars($notif['actor_name']) ?></strong>
                                    <?= htmlspecialchars($notif['message']) ?>
                                </div>
                                <div style="color: var(--text-secondary); font-size: 0.75rem;">
                                    <?= date('M d, g:i a', strtotime($notif['created_at'])) ?>
                                </div>
                            </div>

                            <?php if ($notif['type'] === 'REPLY' || $notif['type'] === 'VOTE'): ?>
                                <a href="<?= BASE_URL ?>/topic/<?= $notif['reference_id'] ?>" class="btn btn-outline" style="font-size: 0.75rem; padding: 4px 8px;">View</a>
                            <?php elseif ($notif['type'] === 'FOLLOW'): ?>
                                <a href="<?= BASE_URL ?>/profile/<?= $notif['actor_id'] ?>" class="btn btn-outline" style="font-size: 0.75rem; padding: 4px 8px;">View</a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
