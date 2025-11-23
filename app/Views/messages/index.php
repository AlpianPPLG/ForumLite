<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2 style="margin-bottom: var(--spacing-lg);">Messages</h2>
            
            <?php if (empty($conversations)): ?>
                <p style="color: var(--text-secondary); text-align: center; padding: var(--spacing-xl);">No messages yet.</p>
            <?php else: ?>
                <div class="topic-list">
                    <?php foreach ($conversations as $conv): ?>
                        <a href="<?= BASE_URL ?>/messages/chat/<?= $conv['contact_id'] ?>" style="display: block; text-decoration: none; color: inherit;">
                            <div style="padding: var(--spacing-md); border-bottom: 1px solid var(--border-color); display: flex; gap: var(--spacing-md); align-items: center; <?= (!$conv['is_read'] && $conv['last_sender_id'] != $_SESSION['user_id']) ? 'background: #f0f9ff;' : '' ?>">
                                <div style="width: 48px; height: 48px; background: #e2e8f0; border-radius: 50%; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                    <?php if (!empty($conv['avatar']) && $conv['avatar'] !== 'default.png'): ?>
                                        <img src="<?= BASE_URL ?>/uploads/avatars/<?= htmlspecialchars($conv['avatar']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                    <?php else: ?>
                                        <span style="font-weight: 700; color: var(--text-secondary);"><?= strtoupper(substr($conv['username'], 0, 1)) ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; justify-content: space-between;">
                                        <strong><?= htmlspecialchars($conv['username']) ?></strong>
                                        <span style="color: var(--text-secondary); font-size: 0.75rem;"><?= date('M d', strtotime($conv['time'])) ?></span>
                                    </div>
                                    <div style="color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?= ($conv['last_sender_id'] == $_SESSION['user_id'] ? 'You: ' : '') . htmlspecialchars($conv['last_message']) ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
