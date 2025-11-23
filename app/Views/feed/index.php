<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<style>
    .feed-container {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 2rem 0;
    }
    
    .feed-grid {
        display: grid;
        grid-template-columns: 1fr 350px;
        gap: 2rem;
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1rem;
    }
    
    @media (max-width: 1024px) {
        .feed-grid {
            grid-template-columns: 1fr;
        }
        .feed-sidebar {
            display: none;
        }
    }
    
    .feed-tabs {
        display: flex;
        background: white;
        border-radius: 16px;
        padding: 0.5rem;
        margin-bottom: 2rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .feed-tab {
        flex: 1;
        padding: 1rem;
        text-align: center;
        border-radius: 12px;
        font-weight: 600;
        color: #64748b;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .feed-tab.active {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .feed-tab:hover:not(.active) {
        background: #f8fafc;
        color: #667eea;
    }
    
    .create-post-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
    }
    
    .create-post-card:hover {
        border-color: #667eea;
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
    }
    
    .create-post-textarea {
        width: 100%;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem;
        font-size: 1rem;
        resize: none;
        transition: all 0.3s ease;
        background: #f8fafc;
        margin-bottom: 1rem;
    }
    
    .create-post-textarea:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    
    .create-post-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }
    
    .create-post-inputs {
        display: flex;
        gap: 0.75rem;
        flex: 1;
        flex-wrap: wrap;
    }
    
    .create-post-input {
        flex: 1;
        min-width: 150px;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.9375rem;
        transition: all 0.3s ease;
    }
    
    .create-post-input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    
    .create-post-actions {
        display: flex;
        gap: 0.75rem;
        align-items: center;
    }
    
    .btn-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        border: 2px solid #e2e8f0;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1.25rem;
    }
    
    .btn-icon:hover {
        border-color: #667eea;
        background: #f8fafc;
        transform: scale(1.05);
    }
    
    .btn-post {
        padding: 0.75rem 2rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .btn-post:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .topic-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 2px solid transparent;
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    
    .topic-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(180deg, #667eea, #764ba2);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .topic-card:hover {
        border-color: #667eea;
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.15);
        transform: translateY(-3px);
    }
    
    .topic-card:hover::before {
        opacity: 1;
    }
    
    .topic-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .topic-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.125rem;
        flex-shrink: 0;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .topic-author-info {
        flex: 1;
    }
    
    .topic-author-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 1rem;
        margin-bottom: 0.25rem;
    }
    
    .topic-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.875rem;
        color: #94a3b8;
    }
    
    .topic-category {
        background: linear-gradient(135deg, #667eea15, #764ba215);
        color: #667eea;
        padding: 0.25rem 0.75rem;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    
    .topic-actions {
        display: flex;
        gap: 0.5rem;
    }
    
    .topic-action-btn {
        padding: 0.375rem 0.75rem;
        border-radius: 8px;
        font-size: 0.8125rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
        background: white;
    }
    
    .topic-action-btn:hover {
        background: #f8fafc;
        border-color: #667eea;
        color: #667eea;
    }
    
    .topic-action-delete {
        color: #ef4444;
        border-color: #fee2e2;
    }
    
    .topic-action-delete:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }
    
    .topic-title {
        font-size: 1.375rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        line-height: 1.4;
    }
    
    .topic-content {
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 1rem;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .topic-stats {
        display: flex;
        gap: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid #f1f5f9;
    }
    
    .topic-stat {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #94a3b8;
        font-size: 0.9375rem;
    }
    
    .topic-stat-icon {
        font-size: 1.125rem;
    }
    
    .feed-sidebar {
        position: sticky;
        top: 100px;
        height: fit-content;
    }
    
    .sidebar-card {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        border: 2px solid #f1f5f9;
    }
    
    .sidebar-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1.5rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .sidebar-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .sidebar-list li {
        margin-bottom: 0.75rem;
    }
    
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        text-decoration: none;
        color: #64748b;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .sidebar-link:hover,
    .sidebar-link.active {
        background: linear-gradient(135deg, #667eea15, #764ba215);
        color: #667eea;
    }
    
    .sidebar-icon {
        font-size: 1.25rem;
    }
    
    .image-preview {
        margin-top: 1rem;
        border-radius: 12px;
        overflow: hidden;
        display: none;
    }
    
    .image-preview.show {
        display: block;
    }
    
    .image-preview img {
        width: 100%;
        max-height: 300px;
        object-fit: cover;
    }
</style>

<main class="feed-container">
    <div class="container">
        <div class="feed-grid">
            <!-- Main Feed -->
            <div>
                <!-- Tabs -->
                <div class="feed-tabs">
                    <a href="<?= BASE_URL ?>/feed" class="feed-tab <?= !isset($_GET['tab']) ? 'active' : '' ?>">
                        For You
                    </a>
                    <a href="<?= BASE_URL ?>/feed?tab=following" class="feed-tab <?= (isset($_GET['tab']) && $_GET['tab'] === 'following') ? 'active' : '' ?>">
                        Following
                    </a>
                </div>

                <!-- Create Post -->
                <div class="create-post-card">
                    <form action="<?= BASE_URL ?>/topic/create" method="POST" enctype="multipart/form-data">
                        <textarea 
                            name="content" 
                            class="create-post-textarea" 
                            rows="3" 
                            placeholder="What's on your mind?" 
                            required
                        ></textarea>
                        
                        <div id="image-preview" class="image-preview">
                            <img id="preview-img" src="" alt="Preview">
                        </div>

                        <div class="create-post-footer">
                            <div class="create-post-inputs">
                                <input 
                                    type="text" 
                                    name="title" 
                                    class="create-post-input" 
                                    placeholder="Title" 
                                    required
                                >
                                <select name="category_id" class="create-post-input" required>
                                    <option value="" disabled selected>Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <div class="create-post-actions">
                                <label for="image-upload" class="btn-icon" title="Add image">
                                    📷
                                </label>
                                <input type="file" id="image-upload" name="image" accept="image/*" style="display: none;" onchange="previewImage(this)">
                                
                                <button type="submit" class="btn-post">Post</button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Topics List -->
                <div class="topic-list">
                    <?php if (empty($topics)): ?>
                        <div class="topic-card" style="text-align: center; padding: 3rem;">
                            <p style="color: #94a3b8; font-size: 1.125rem;">No topics found. Be the first to post!</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($topics as $topic): ?>
                            <div class="topic-card" onclick="window.location='<?= BASE_URL ?>/topic/<?= $topic['id'] ?>'">
                                <div class="topic-header">
                                    <div class="topic-avatar">
                                        <?= strtoupper(substr($topic['username'], 0, 1)) ?>
                                    </div>
                                    <div class="topic-author-info">
                                        <div class="topic-author-name"><?= htmlspecialchars($topic['username']) ?></div>
                                        <div class="topic-meta">
                                            <span class="topic-category"><?= htmlspecialchars($topic['category_name']) ?></span>
                                            <span>•</span>
                                            <span><?= date('M d, Y', strtotime($topic['created_at'])) ?></span>
                                        </div>
                                    </div>
                                    <?php if (isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $topic['user_id'] || $_SESSION['role'] == 'ADMIN')): ?>
                                        <div class="topic-actions" onclick="event.stopPropagation();">
                                            <a href="<?= BASE_URL ?>/topic/edit/<?= $topic['id'] ?>" class="topic-action-btn">Edit</a>
                                            <a href="<?= BASE_URL ?>/topic/delete/<?= $topic['id'] ?>" class="topic-action-btn topic-action-delete" onclick="return confirm('Are you sure?')">Delete</a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                
                                <h3 class="topic-title"><?= htmlspecialchars($topic['title']) ?></h3>
                                <p class="topic-content"><?= strip_tags($topic['content']) ?></p>
                                
                                <div class="topic-stats">
                                    <div class="topic-stat">
                                        <span class="topic-stat-icon">💬</span>
                                        <span><?= $topic['reply_count_real'] ?> Replies</span>
                                    </div>
                                    <div class="topic-stat">
                                        <span class="topic-stat-icon">👁️</span>
                                        <span><?= $topic['views_count'] ?> Views</span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="feed-sidebar">
                <div class="sidebar-card">
                    <h3 class="sidebar-title">Categories</h3>
                    <ul class="sidebar-list">
                        <li>
                            <a href="<?= BASE_URL ?>/feed" class="sidebar-link <?= empty($filters['category_id']) ? 'active' : '' ?>">
                                <span class="sidebar-icon">🌐</span>
                                <span>All Topics</span>
                            </a>
                        </li>
                        <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="<?= BASE_URL ?>/feed?category=<?= $cat['id'] ?>" class="sidebar-link <?= ($filters['category_id'] ?? '') == $cat['id'] ? 'active' : '' ?>">
                                    <span class="sidebar-icon">#</span>
                                    <span><?= htmlspecialchars($cat['name']) ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="sidebar-card">
                    <h3 class="sidebar-title">Quick Links</h3>
                    <ul class="sidebar-list">
                        <li>
                            <a href="<?= BASE_URL ?>/feed?user_id=<?= $_SESSION['user_id'] ?>" class="sidebar-link">
                                <span class="sidebar-icon">📝</span>
                                <span>My Topics</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/profile" class="sidebar-link">
                                <span class="sidebar-icon">👤</span>
                                <span>My Profile</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?= BASE_URL ?>/communities" class="sidebar-link">
                                <span class="sidebar-icon">🏘️</span>
                                <span>Communities</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function previewImage(input) {
    const preview = document.getElementById('image-preview');
    const img = document.getElementById('preview-img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.classList.add('show');
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.classList.remove('show');
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
