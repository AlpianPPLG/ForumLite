<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <!-- Community Header -->
    <div style="background: white; border-bottom: 1px solid var(--border-color); padding: var(--spacing-xl) 0; margin-bottom: var(--spacing-xl);">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div style="display: flex; gap: var(--spacing-lg);">
                    <div style="width: 80px; height: 80px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 700; color: var(--text-secondary);">
                        c/
                    </div>
                    <div>
                        <h1 style="margin-bottom: 4px;"><?= htmlspecialchars($community['title']) ?></h1>
                        <div style="color: var(--text-secondary); font-weight: 600; margin-bottom: var(--spacing-sm);">c/<?= htmlspecialchars($community['name']) ?></div>
                        <div style="color: var(--text-secondary); font-size: 0.9rem; max-width: 600px;"><?= htmlspecialchars($community['description']) ?></div>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-weight: 700; font-size: 1.2rem; margin-bottom: var(--spacing-sm);"><?= $memberCount ?> Members</div>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <button id="join-btn" class="btn <?= $isMember ? 'btn-outline' : 'btn-primary' ?>" onclick="toggleJoin(<?= $community['id'] ?>)">
                            <?= $isMember ? 'Joined' : 'Join Community' ?>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 300px; gap: var(--spacing-xl);">
            <!-- Feed -->
            <div>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Post to Community -->
                    <div class="card" style="margin-bottom: var(--spacing-lg);">
                        <form action="<?= BASE_URL ?>/topic/create" method="POST">
                            <input type="hidden" name="community_id" value="<?= $community['id'] ?>">
                            <input type="hidden" name="category_id" value="1"> <!-- Default category fallback -->
                            
                            <div style="margin-bottom: var(--spacing-md);">
                                <textarea name="content" class="form-control" rows="3" placeholder="Post something to c/<?= htmlspecialchars($community['name']) ?>..." style="border: none; resize: none; font-size: 1.1rem; padding: 0;" required></textarea>
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--border-color); padding-top: var(--spacing-md);">
                                <div style="flex: 1; margin-right: var(--spacing-md);">
                                    <input type="text" name="title" class="form-control" placeholder="Title" style="font-size: 0.9rem;" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Post</button>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>

                <div class="topic-list">
                    <?php if (empty($topics)): ?>
                        <div class="card" style="text-align: center; padding: var(--spacing-xl);">
                            <p style="color: var(--text-secondary);">No topics in this community yet.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($topics as $topic): ?>
                            <div class="card topic-item-feed" style="margin-bottom: var(--spacing-md); cursor: pointer;" onclick="window.location='<?= BASE_URL ?>/topic/<?= $topic['id'] ?>'">
                                <div style="display: flex; gap: var(--spacing-md);">
                                    <div style="flex-shrink: 0;">
                                        <div style="width: 48px; height: 48px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: var(--text-primary);">
                                            <?= strtoupper(substr($topic['username'], 0, 1)) ?>
                                        </div>
                                    </div>
                                    <div style="flex: 1;">
                                        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                                            <div>
                                                <span style="font-weight: 700;"><?= htmlspecialchars($topic['username']) ?></span>
                                                <span style="color: var(--text-secondary); font-size: 0.875rem;">&bull; <?= date('M d', strtotime($topic['created_at'])) ?></span>
                                            </div>
                                        </div>
                                        
                                        <h3 style="font-size: 1.1rem; margin: 4px 0;"><?= htmlspecialchars($topic['title']) ?></h3>
                                        <p style="color: var(--text-secondary); margin-bottom: var(--spacing-md); display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
                                            <?= strip_tags($topic['content']) ?>
                                        </p>

                                        <div style="display: flex; gap: var(--spacing-xl); color: var(--text-secondary); font-size: 0.875rem;">
                                            <span>💬 <?= $topic['reply_count_real'] ?> Replies</span>
                                            <span>👁️ <?= $topic['views_count'] ?> Views</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <div class="card">
                    <h3>About Community</h3>
                    <p style="color: var(--text-secondary); margin-top: var(--spacing-sm);"><?= htmlspecialchars($community['description']) ?></p>
                    <hr style="margin: var(--spacing-md) 0; border: 0; border-top: 1px solid var(--border-color);">
                    <div style="font-size: 0.9rem;">
                        <div>Created <?= date('M d, Y', strtotime($community['created_at'])) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function toggleJoin(commId) {
    const btn = document.getElementById('join-btn');
    const isJoined = btn.textContent.trim() === 'Joined';
    const url = isJoined ? '<?= BASE_URL ?>/communities/leave/' + commId : '<?= BASE_URL ?>/communities/join/' + commId;

    fetch(url, { method: 'POST' })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (isJoined) {
                btn.textContent = 'Join Community';
                btn.classList.remove('btn-outline');
                btn.classList.add('btn-primary');
            } else {
                btn.textContent = 'Joined';
                btn.classList.remove('btn-primary');
                btn.classList.add('btn-outline');
            }
            location.reload();
        }
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
