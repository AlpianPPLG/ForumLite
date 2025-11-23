<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<style>
    .profile-container {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 3rem 0;
    }
    
    .profile-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
    }
    
    .profile-header-card {
        background: white;
        border-radius: 24px;
        padding: 3rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 2px solid #f1f5f9;
        position: relative;
        overflow: hidden;
    }
    
    .profile-header-bg {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 150px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        opacity: 0.1;
    }
    
    .profile-header-content {
        position: relative;
        z-index: 2;
        display: flex;
        gap: 2rem;
        align-items: flex-start;
        flex-wrap: wrap;
    }
    
    .profile-avatar-large {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 4rem;
        font-weight: 700;
        overflow: hidden;
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.3);
        border: 5px solid white;
        flex-shrink: 0;
    }
    
    .profile-avatar-large img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .profile-info {
        flex: 1;
        min-width: 300px;
    }
    
    .profile-name {
        font-size: 2.5rem;
        font-weight: 900;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }
    
    .profile-username {
        color: #64748b;
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }
    
    .profile-bio {
        color: #475569;
        line-height: 1.7;
        margin-bottom: 1.5rem;
        font-size: 1.0625rem;
    }
    
    .profile-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        color: #64748b;
        font-size: 0.9375rem;
        margin-bottom: 1.5rem;
    }
    
    .profile-meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .profile-stats {
        display: flex;
        gap: 2rem;
        flex-wrap: wrap;
    }
    
    .profile-stat {
        text-align: center;
    }
    
    .profile-stat-value {
        font-size: 2rem;
        font-weight: 900;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .profile-stat-label {
        color: #64748b;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .profile-actions {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .btn-edit-profile {
        padding: 0.875rem 2rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-edit-profile:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .btn-follow {
        padding: 0.875rem 2rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-follow.following {
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
        box-shadow: none;
    }
    
    .btn-follow:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .btn-message {
        padding: 0.875rem 2rem;
        background: white;
        color: #667eea;
        border: 2px solid #667eea;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }
    
    .btn-message:hover {
        background: #f8fafc;
        transform: translateY(-2px);
    }
    
    .badges-section {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 2px solid #f1f5f9;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .badges-grid {
        display: flex;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .badge-item {
        background: linear-gradient(135deg, #fbbf2415, #f59e0b15);
        color: #f59e0b;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        box-shadow: 0 2px 10px rgba(251, 191, 36, 0.1);
    }
    
    .topics-section {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 2px solid #f1f5f9;
    }
    
    .topic-item {
        padding: 1.5rem;
        border-radius: 16px;
        margin-bottom: 1rem;
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .topic-item:hover {
        border-color: #667eea;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);
        transform: translateY(-2px);
    }
    
    .topic-item-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.5rem;
    }
    
    .topic-item-meta {
        display: flex;
        gap: 1rem;
        color: #94a3b8;
        font-size: 0.875rem;
        flex-wrap: wrap;
    }
    
    .topic-category-tag {
        background: linear-gradient(135deg, #667eea15, #764ba215);
        color: #667eea;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    .empty-state {
        text-align: center;
        padding: 3rem;
        color: #94a3b8;
    }
    
    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
</style>

<main class="profile-container">
    <div class="container">
        <div class="profile-wrapper">
            <!-- Profile Header -->
            <div class="profile-header-card">
                <div class="profile-header-bg"></div>
                <div class="profile-header-content">
                    <div class="profile-avatar-large">
                        <?php if (!empty($user['avatar']) && $user['avatar'] !== 'default.png'): ?>
                            <img src="<?= BASE_URL ?>/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar">
                        <?php else: ?>
                            <?= strtoupper(substr($user['username'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="profile-info">
                        <h1 class="profile-name"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></h1>
                        <div class="profile-username">@<?= htmlspecialchars($user['username']) ?></div>
                        
                        <?php if (!empty($user['bio'])): ?>
                            <p class="profile-bio"><?= nl2br(htmlspecialchars($user['bio'])) ?></p>
                        <?php endif; ?>
                        
                        <div class="profile-meta">
                            <?php if (!empty($user['location'])): ?>
                                <div class="profile-meta-item">
                                    <span>📍</span>
                                    <span><?= htmlspecialchars($user['location']) ?></span>
                                </div>
                            <?php endif; ?>
                            <div class="profile-meta-item">
                                <span>📅</span>
                                <span>Joined <?= date('M Y', strtotime($user['created_at'])) ?></span>
                            </div>
                        </div>
                        
                        <div class="profile-stats">
                            <div class="profile-stat">
                                <div class="profile-stat-value"><?= $followingCount ?></div>
                                <div class="profile-stat-label">Following</div>
                            </div>
                            <div class="profile-stat">
                                <div class="profile-stat-value"><?= $followersCount ?></div>
                                <div class="profile-stat-label">Followers</div>
                            </div>
                            <div class="profile-stat">
                                <div class="profile-stat-value"><?= $user['reputation_score'] ?? 0 ?></div>
                                <div class="profile-stat-label">Reputation</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="profile-actions">
                        <?php if ($isOwnProfile): ?>
                            <a href="<?= BASE_URL ?>/profile/edit" class="btn-edit-profile">
                                ✏️ Edit Profile
                            </a>
                        <?php else: ?>
                            <button id="follow-btn" class="btn-follow <?= $isFollowing ? 'following' : '' ?>" onclick="toggleFollow(<?= $user['id'] ?>)">
                                <?= $isFollowing ? '✓ Following' : '+ Follow' ?>
                            </button>
                            <a href="<?= BASE_URL ?>/messages/chat/<?= $user['id'] ?>" class="btn-message">
                                💬 Message
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Badges Section -->
            <?php
            $db = new \App\Config\Database();
            $conn = $db->connect();
            $stmt = $conn->prepare("SELECT b.* FROM badges b JOIN user_badges ub ON b.id = ub.badge_id WHERE ub.user_id = :id");
            $stmt->bindParam(':id', $user['id']);
            $stmt->execute();
            $badges = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <?php if (!empty($badges)): ?>
                <div class="badges-section">
                    <h2 class="section-title">🏆 Badges</h2>
                    <div class="badges-grid">
                        <?php foreach ($badges as $badge): ?>
                            <div class="badge-item">
                                <span>🏅</span>
                                <span><?= htmlspecialchars($badge['name']) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Topics Section -->
            <div class="topics-section">
                <h2 class="section-title">📝 Recent Topics</h2>
                
                <?php if (empty($topics)): ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <p>No topics yet.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($topics as $topic): ?>
                        <div class="topic-item" onclick="window.location='<?= BASE_URL ?>/topic/<?= $topic['id'] ?>'">
                            <h3 class="topic-item-title"><?= htmlspecialchars($topic['title']) ?></h3>
                            <div class="topic-item-meta">
                                <span class="topic-category-tag"><?= htmlspecialchars($topic['category_name']) ?></span>
                                <span>•</span>
                                <span><?= date('M d, Y', strtotime($topic['created_at'])) ?></span>
                                <span>•</span>
                                <span><?= $topic['reply_count'] ?? 0 ?> replies</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
function toggleFollow(userId) {
    const btn = document.getElementById('follow-btn');
    const isFollowing = btn.classList.contains('following');
    const url = isFollowing ? '<?= BASE_URL ?>/profile/unfollow/' + userId : '<?= BASE_URL ?>/profile/follow/' + userId;

    fetch(url, { method: 'POST' })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (isFollowing) {
                btn.textContent = '+ Follow';
                btn.classList.remove('following');
            } else {
                btn.textContent = '✓ Following';
                btn.classList.add('following');
            }
            location.reload();
        }
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
