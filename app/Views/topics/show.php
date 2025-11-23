<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<style>
    .topic-detail-container {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .topic-detail-wrapper {
        max-width: 900px;
        margin: 0 auto;
        padding: 0 1rem;
    }
    
    .back-button {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #64748b;
        text-decoration: none;
        font-weight: 600;
        margin-bottom: 2rem;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: white;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .back-button:hover {
        background: #f8fafc;
        color: #667eea;
        transform: translateX(-5px);
    }
    
    .topic-main-card {
        background: white;
        border-radius: 24px;
        padding: 3rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 2px solid #f1f5f9;
    }
    
    .topic-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .topic-category-badge {
        background: linear-gradient(135deg, #667eea15, #764ba215);
        color: #667eea;
        padding: 0.5rem 1.25rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.875rem;
        display: inline-block;
    }
    
    .topic-pinned-badge {
        background: linear-gradient(135deg, #fbbf24, #f59e0b);
        color: white;
        padding: 0.5rem 1.25rem;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.875rem;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
    }
    
    .topic-main-title {
        font-size: 2.5rem;
        font-weight: 900;
        color: #1e293b;
        margin-bottom: 1.5rem;
        line-height: 1.3;
    }
    
    .topic-author-section {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid #f1f5f9;
        margin-bottom: 2rem;
    }
    
    .topic-author-avatar {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.5rem;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .topic-author-info {
        flex: 1;
    }
    
    .topic-author-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.125rem;
        margin-bottom: 0.25rem;
    }
    
    .topic-date {
        color: #94a3b8;
        font-size: 0.9375rem;
    }
    
    .topic-like-section {
        display: flex;
        gap: 0.75rem;
    }
    
    .btn-like {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        border: 2px solid #e2e8f0;
        background: white;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    
    .btn-like.liked {
        background: linear-gradient(135deg, #ec4899, #f43f5e);
        color: white;
        border-color: #ec4899;
        box-shadow: 0 4px 15px rgba(236, 72, 153, 0.3);
    }
    
    .btn-like:hover:not(.liked) {
        border-color: #ec4899;
        background: #fdf2f8;
    }
    
    .btn-report {
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        border: 2px solid #fee2e2;
        background: white;
        color: #ef4444;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .btn-report:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }
    
    .topic-main-content {
        font-size: 1.125rem;
        line-height: 1.8;
        color: #475569;
        margin-bottom: 2rem;
    }
    
    .topic-media {
        margin: 2rem 0;
        border-radius: 16px;
        overflow: hidden;
    }
    
    .topic-media img {
        width: 100%;
        max-height: 500px;
        object-fit: cover;
    }
    
    .replies-section {
        margin-top: 3rem;
    }
    
    .replies-header {
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 2rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .reply-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    
    .reply-card:hover {
        border-color: #667eea;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.1);
    }
    
    .reply-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
    
    .reply-author {
        display: flex;
        align-items: center;
        gap: 1rem;
    }
    
    .reply-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1rem;
    }
    
    .reply-author-name {
        font-weight: 700;
        color: #1e293b;
    }
    
    .reply-date {
        color: #94a3b8;
        font-size: 0.875rem;
    }
    
    .admin-badge {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 700;
    }
    
    .reply-content {
        color: #475569;
        line-height: 1.7;
        margin-bottom: 1.5rem;
    }
    
    .reply-actions {
        display: flex;
        gap: 1rem;
        align-items: center;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }
    
    .vote-btn {
        padding: 0.5rem 1rem;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        background: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 0.875rem;
    }
    
    .vote-btn:hover {
        border-color: #667eea;
        background: #f8fafc;
    }
    
    .vote-score {
        font-weight: 700;
        color: #667eea;
        font-size: 1.125rem;
    }
    
    .reply-form-card {
        background: white;
        border-radius: 20px;
        padding: 2.5rem;
        margin-top: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 2px solid #f1f5f9;
    }
    
    .reply-form-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        color: #1e293b;
    }
    
    .reply-textarea {
        width: 100%;
        padding: 1.25rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        resize: vertical;
        transition: all 0.3s ease;
        background: #f8fafc;
        margin-bottom: 1.5rem;
    }
    
    .reply-textarea:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    
    .btn-submit-reply {
        padding: 1rem 2.5rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.0625rem;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-submit-reply:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .login-prompt {
        background: linear-gradient(135deg, #667eea15, #764ba215);
        border-radius: 20px;
        padding: 3rem;
        text-align: center;
        margin-top: 2rem;
    }
    
    .login-prompt p {
        color: #64748b;
        font-size: 1.125rem;
        margin-bottom: 1.5rem;
    }
    
    .login-prompt a {
        color: #667eea;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .login-prompt a:hover {
        color: #764ba2;
        text-decoration: underline;
    }
</style>

<main class="topic-detail-container">
    <div class="container">
        <div class="topic-detail-wrapper">
            <a href="<?= BASE_URL ?>/feed" class="back-button">
                ← Back to Feed
            </a>

            <!-- Main Topic Card -->
            <div class="topic-main-card">
                <div class="topic-header-row">
                    <div>
                        <span class="topic-category-badge"><?= htmlspecialchars($topic['category_name']) ?></span>
                        <?php if ($topic['is_pinned']): ?>
                            <span class="topic-pinned-badge">📌 PINNED</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <h1 class="topic-main-title"><?= htmlspecialchars($topic['title']) ?></h1>
                
                <div class="topic-author-section">
                    <div class="topic-author-avatar">
                        <?= strtoupper(substr($topic['username'], 0, 1)) ?>
                    </div>
                    <div class="topic-author-info">
                        <div class="topic-author-name"><?= htmlspecialchars($topic['username']) ?></div>
                        <div class="topic-date"><?= date('F j, Y, g:i a', strtotime($topic['created_at'])) ?></div>
                    </div>
                    
                    <div class="topic-like-section">
                        <?php 
                        $topicModel = new \App\Models\Topic();
                        $hasLiked = isset($_SESSION['user_id']) ? $topicModel->hasLiked($topic['id'], $_SESSION['user_id']) : false;
                        ?>
                        <button id="like-topic-btn" class="btn-like <?= $hasLiked ? 'liked' : '' ?>" onclick="toggleTopicLike(<?= $topic['id'] ?>)">
                            <?= $hasLiked ? '❤️' : '🤍' ?> <?= $topic['like_count'] ?>
                        </button>
                        <button class="btn-report" onclick="reportItem('TOPIC', <?= $topic['id'] ?>, <?= $topic['user_id'] ?>)">
                            🚩 Report
                        </button>
                    </div>
                </div>
                
                <div class="topic-main-content">
                    <?= nl2br(htmlspecialchars($topic['content'])) ?>
                </div>

                <?php 
                $mediaModel = new \App\Models\Media();
                $media = $mediaModel->getByTopicId($topic['id']);
                if (!empty($media)): 
                ?>
                    <div class="topic-media">
                        <?php foreach ($media as $m): ?>
                            <img src="<?= BASE_URL ?>/uploads/media/<?= htmlspecialchars($m['file_path']) ?>" alt="Topic media">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Replies Section -->
            <div class="replies-section">
                <h2 class="replies-header">Replies (<span id="reply-count"><?= count($posts) ?></span>)</h2>
                
                <div id="posts-container">
                    <?php foreach ($posts as $post): ?>
                        <div class="reply-card">
                            <div class="reply-header">
                                <div class="reply-author">
                                    <div class="reply-avatar">
                                        <?= strtoupper(substr($post['username'], 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="reply-author-name"><?= htmlspecialchars($post['username']) ?></div>
                                        <div class="reply-date"><?= date('M d, Y g:i a', strtotime($post['created_at'])) ?></div>
                                    </div>
                                </div>
                                <?php if ($post['role'] === 'ADMIN'): ?>
                                    <span class="admin-badge">ADMIN</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="reply-content">
                                <?= nl2br(htmlspecialchars($post['content'])) ?>
                            </div>
                            
                            <div class="reply-actions">
                                <button class="vote-btn" data-post-id="<?= $post['id'] ?>" data-type="UPVOTE">👍 Upvote</button>
                                <span class="vote-score"><?= $post['vote_score'] ?? 0 ?></span>
                                <button class="vote-btn" data-post-id="<?= $post['id'] ?>" data-type="DOWNVOTE">👎 Downvote</button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Reply Form -->
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="reply-form-card">
                    <h3 class="reply-form-title">Leave a Reply</h3>
                    <form id="reply-form">
                        <input type="hidden" id="topic_id" value="<?= $topic['id'] ?>">
                        <textarea 
                            id="reply_content" 
                            class="reply-textarea" 
                            rows="5" 
                            placeholder="Write your reply..." 
                            required
                        ></textarea>
                        <button type="submit" class="btn-submit-reply">Post Reply</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="login-prompt">
                    <p>Please <a href="<?= BASE_URL ?>/login">login</a> or <a href="<?= BASE_URL ?>/register">register</a> to reply.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script src="<?= BASE_URL ?>/js/ajax.js"></script>
<script>
function toggleTopicLike(topicId) {
    fetch('<?= BASE_URL ?>/topic/like/' + topicId, { method: 'POST' })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('Please login to like topics');
        }
    });
}

function reportItem(type, id, userId) {
    const reason = prompt("Please enter a reason for reporting (Spam, Harassment, etc):");
    if (!reason) return;

    const data = {
        reason: reason,
        reported_user_id: userId
    };

    if (type === 'TOPIC') data.topic_id = id;
    if (type === 'POST') data.post_id = id;

    fetch('<?= BASE_URL ?>/api/report', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Report submitted. Thank you for helping keep the community safe.');
        } else {
            alert('Failed to submit report. Please try again.');
        }
    });
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
