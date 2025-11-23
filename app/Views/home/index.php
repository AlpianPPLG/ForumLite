<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<style>
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 120px 0;
        position: relative;
        overflow: hidden;
    }
    
    .hero-bg-circle {
        position: absolute;
        border-radius: 50%;
        filter: blur(80px);
        opacity: 0.3;
    }
    
    .hero-bg-circle-1 {
        top: 10%;
        left: 5%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.3);
        animation: float 8s ease-in-out infinite;
    }
    
    .hero-bg-circle-2 {
        bottom: 5%;
        right: 10%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.2);
        animation: float 10s ease-in-out infinite reverse;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-30px) rotate(10deg); }
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
        max-width: 900px;
        margin: 0 auto;
        text-align: center;
    }
    
    .hero-title {
        font-size: 4rem;
        font-weight: 900;
        margin-bottom: 1.5rem;
        line-height: 1.1;
        text-shadow: 0 4px 30px rgba(0, 0, 0, 0.2);
    }
    
    .hero-title-gradient {
        background: linear-gradient(to right, #ffd89b, #19547b);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .hero-subtitle {
        font-size: 1.5rem;
        opacity: 0.95;
        margin-bottom: 2.5rem;
        font-weight: 300;
        line-height: 1.6;
    }
    
    .hero-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-hero-primary {
        background: white;
        color: #667eea;
        padding: 18px 50px;
        font-size: 1.125rem;
        font-weight: 700;
        border-radius: 50px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
        border: none;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-hero-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 50px rgba(0, 0, 0, 0.3);
    }
    
    .btn-hero-secondary {
        background: rgba(255, 255, 255, 0.15);
        color: white;
        padding: 18px 50px;
        font-size: 1.125rem;
        font-weight: 700;
        border-radius: 50px;
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.3);
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-hero-secondary:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.5);
    }
    
    .stats-section {
        padding: 100px 0;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .stat-card {
        background: white;
        padding: 3rem 2rem;
        border-radius: 24px;
        text-align: center;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(102, 126, 234, 0.1);
    }
    
    .stat-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 20px 60px rgba(102, 126, 234, 0.2);
    }
    
    .stat-icon {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        display: inline-block;
        animation: bounce 2s ease-in-out infinite;
    }
    
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .stat-value {
        font-size: 3.5rem;
        font-weight: 900;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 1.125rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .features-section {
        padding: 120px 0;
        background: white;
    }
    
    .section-header {
        text-align: center;
        margin-bottom: 80px;
    }
    
    .section-title {
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 1rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .section-subtitle {
        color: #64748b;
        font-size: 1.25rem;
        max-width: 600px;
        margin: 0 auto;
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2.5rem;
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .feature-card {
        padding: 2.5rem;
        border-radius: 20px;
        background: white;
        border: 2px solid #f1f5f9;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        transform: scaleX(0);
        transition: transform 0.3s ease;
    }
    
    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.15);
        border-color: #667eea;
    }
    
    .feature-card:hover::before {
        transform: scaleX(1);
    }
    
    .feature-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    
    .feature-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 1rem;
        color: #1e293b;
    }
    
    .feature-description {
        color: #64748b;
        line-height: 1.8;
        font-size: 1.0625rem;
    }
    
    .topics-section {
        padding: 120px 0;
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
    }
    
    .topic-card {
        background: white;
        padding: 2rem;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        transition: all 0.3s ease;
        cursor: pointer;
        border-left: 5px solid #667eea;
        margin-bottom: 1.5rem;
    }
    
    .topic-card:hover {
        transform: translateX(10px);
        box-shadow: 0 10px 40px rgba(102, 126, 234, 0.15);
    }
    
    .topic-author {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1rem;
    }
    
    .topic-avatar {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.25rem;
    }
    
    .topic-author-info {
        flex: 1;
    }
    
    .topic-author-name {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.0625rem;
    }
    
    .topic-date {
        font-size: 0.875rem;
        color: #94a3b8;
    }
    
    .topic-title {
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
        color: #1e293b;
    }
    
    .topic-excerpt {
        color: #64748b;
        line-height: 1.7;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    .cta-section {
        padding: 120px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        position: relative;
        overflow: hidden;
    }
    
    .cta-bg-circle {
        position: absolute;
        top: -30%;
        right: -15%;
        width: 800px;
        height: 800px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        filter: blur(120px);
    }
    
    .cta-content {
        position: relative;
        z-index: 2;
        text-align: center;
        max-width: 700px;
        margin: 0 auto;
    }
    
    .cta-title {
        font-size: 3rem;
        font-weight: 900;
        margin-bottom: 1.5rem;
    }
    
    .cta-subtitle {
        font-size: 1.375rem;
        opacity: 0.95;
        margin-bottom: 2.5rem;
        line-height: 1.6;
    }
</style>

<main>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-bg-circle hero-bg-circle-1"></div>
        <div class="hero-bg-circle hero-bg-circle-2"></div>
        
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    Welcome to <span class="hero-title-gradient">ForumLite</span>
                </h1>
                <p class="hero-subtitle">
                    Join thousands of users sharing ideas, building communities, and connecting with people worldwide
                </p>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="hero-buttons">
                        <a href="<?= BASE_URL ?>/feed" class="btn-hero-primary">
                            Explore Feed →
                        </a>
                    </div>
                <?php else: ?>
                    <div class="hero-buttons">
                        <a href="<?= BASE_URL ?>/register" class="btn-hero-primary">
                            Get Started Free
                        </a>
                        <a href="<?= BASE_URL ?>/login" class="btn-hero-secondary">
                            Sign In
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-value"><?= number_format($total_users) ?>+</div>
                    <div class="stat-label">Active Members</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">💬</div>
                    <div class="stat-value"><?= number_format($total_topics) ?>+</div>
                    <div class="stat-label">Discussions</div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🌟</div>
                    <div class="stat-value">24/7</div>
                    <div class="stat-label">Active Community</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Why Choose ForumLite?</h2>
                <p class="section-subtitle">Everything you need to build and grow your community</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🚀</div>
                    <h3 class="feature-title">Lightning Fast</h3>
                    <p class="feature-description">Optimized performance ensures smooth browsing and instant interactions</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3 class="feature-title">Beautiful Design</h3>
                    <p class="feature-description">Modern, clean interface that makes discussions enjoyable</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3 class="feature-title">Secure & Private</h3>
                    <p class="feature-description">Your data is protected with industry-standard security</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🌐</div>
                    <h3 class="feature-title">Global Community</h3>
                    <p class="feature-description">Connect with people from around the world</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">⚡</div>
                    <h3 class="feature-title">Real-time Updates</h3>
                    <p class="feature-description">Stay updated with instant notifications and live interactions</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">📱</div>
                    <h3 class="feature-title">Mobile Friendly</h3>
                    <p class="feature-description">Fully responsive design works perfectly on any device</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Recent Topics Section -->
    <section class="topics-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Trending Discussions</h2>
                <p class="section-subtitle">Join the conversation on popular topics</p>
            </div>

            <div style="max-width: 900px; margin: 0 auto;">
                <?php foreach ($recent_topics as $topic): ?>
                    <div class="topic-card" onclick="window.location='<?= BASE_URL ?>/topic/<?= $topic['id'] ?>'">
                        <div class="topic-author">
                            <div class="topic-avatar">
                                <?= strtoupper(substr($topic['username'], 0, 1)) ?>
                            </div>
                            <div class="topic-author-info">
                                <div class="topic-author-name"><?= htmlspecialchars($topic['username']) ?></div>
                                <div class="topic-date"><?= date('M d, Y', strtotime($topic['created_at'])) ?></div>
                            </div>
                        </div>
                        <h3 class="topic-title"><?= htmlspecialchars($topic['title']) ?></h3>
                        <p class="topic-excerpt">
                            <?= htmlspecialchars(substr(strip_tags($topic['content']), 0, 150)) ?>...
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>

            <div style="text-align: center; margin-top: 3rem;">
                <a href="<?= BASE_URL ?>/<?= isset($_SESSION['user_id']) ? 'feed' : 'login' ?>" class="btn-hero-primary">
                    View All Discussions →
                </a>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="cta-bg-circle"></div>
        
        <div class="container">
            <div class="cta-content">
                <h2 class="cta-title">Ready to Join?</h2>
                <p class="cta-subtitle">
                    Start your journey today and become part of our growing community
                </p>
                
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="<?= BASE_URL ?>/register" class="btn-hero-primary">
                        Create Free Account
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
