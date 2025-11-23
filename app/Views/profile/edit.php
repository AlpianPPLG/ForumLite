<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<style>
    .edit-profile-container {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
        min-height: 100vh;
        padding: 3rem 0;
    }
    
    .edit-profile-wrapper {
        max-width: 800px;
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
    
    .edit-profile-card {
        background: white;
        border-radius: 24px;
        padding: 3rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 2px solid #f1f5f9;
    }
    
    .edit-profile-header {
        text-align: center;
        margin-bottom: 3rem;
    }
    
    .edit-profile-title {
        font-size: 2.5rem;
        font-weight: 900;
        background: linear-gradient(135deg, #667eea, #764ba2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.5rem;
    }
    
    .edit-profile-subtitle {
        color: #64748b;
        font-size: 1.0625rem;
    }
    
    .avatar-upload-section {
        text-align: center;
        margin-bottom: 3rem;
        padding-bottom: 3rem;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .avatar-preview-wrapper {
        position: relative;
        display: inline-block;
        margin-bottom: 1.5rem;
    }
    
    .avatar-preview {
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
        position: relative;
    }
    
    .avatar-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        cursor: pointer;
        border-radius: 50%;
    }
    
    .avatar-preview-wrapper:hover .avatar-overlay {
        opacity: 1;
    }
    
    .avatar-overlay-text {
        color: white;
        font-weight: 600;
        font-size: 0.875rem;
    }
    
    .avatar-upload-label {
        display: inline-block;
        padding: 0.875rem 2rem;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 12px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    
    .avatar-upload-label:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .avatar-upload-input {
        display: none;
    }
    
    .form-section {
        margin-bottom: 2rem;
    }
    
    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 700;
        color: #1e293b;
        font-size: 1rem;
    }
    
    .form-input {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    
    .form-textarea {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 1rem;
        resize: vertical;
        min-height: 120px;
        transition: all 0.3s ease;
        background: #f8fafc;
    }
    
    .form-textarea:focus {
        outline: none;
        border-color: #667eea;
        background: white;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
    }
    
    .form-hint {
        display: block;
        margin-top: 0.5rem;
        color: #94a3b8;
        font-size: 0.875rem;
    }
    
    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 3rem;
        padding-top: 2rem;
        border-top: 2px solid #f1f5f9;
    }
    
    .btn-cancel {
        padding: 1rem 2rem;
        border: 2px solid #e2e8f0;
        background: white;
        color: #64748b;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1.0625rem;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    
    .btn-cancel:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    
    .btn-save {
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
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
    }
    
    .profile-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin-bottom: 3rem;
        padding-bottom: 3rem;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .stat-box {
        text-align: center;
        padding: 1.5rem;
        background: linear-gradient(135deg, #667eea15, #764ba215);
        border-radius: 16px;
    }
    
    .stat-value {
        font-size: 2rem;
        font-weight: 900;
        color: #667eea;
        margin-bottom: 0.5rem;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.875rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>

<main class="edit-profile-container">
    <div class="container">
        <div class="edit-profile-wrapper">
            <a href="<?= BASE_URL ?>/profile" class="back-button">
                ← Back to Profile
            </a>

            <div class="edit-profile-card">
                <div class="edit-profile-header">
                    <h1 class="edit-profile-title">Edit Profile</h1>
                    <p class="edit-profile-subtitle">Update your profile information</p>
                </div>

                <form action="<?= BASE_URL ?>/profile/update" method="POST" enctype="multipart/form-data">
                    <!-- Avatar Upload -->
                    <div class="avatar-upload-section">
                        <div class="avatar-preview-wrapper">
                            <div class="avatar-preview" id="avatar-preview">
                                <?php if (!empty($user['avatar']) && $user['avatar'] !== 'default.png'): ?>
                                    <img src="<?= BASE_URL ?>/uploads/avatars/<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar" id="avatar-img">
                                <?php else: ?>
                                    <span id="avatar-initial"><?= strtoupper(substr($user['username'], 0, 1)) ?></span>
                                <?php endif; ?>
                                <div class="avatar-overlay" onclick="document.getElementById('avatar-input').click()">
                                    <span class="avatar-overlay-text">📷 Change</span>
                                </div>
                            </div>
                        </div>
                        <br>
                        <label for="avatar-input" class="avatar-upload-label">
                            Upload New Avatar
                        </label>
                        <input 
                            type="file" 
                            id="avatar-input" 
                            name="avatar" 
                            accept="image/*" 
                            class="avatar-upload-input"
                            onchange="previewAvatar(this)"
                        >
                        <span class="form-hint">JPG, PNG or GIF. Max size 2MB.</span>
                    </div>

                    <!-- Profile Stats -->
                    <div class="profile-stats">
                        <div class="stat-box">
                            <div class="stat-value"><?= $user['reputation_score'] ?? 0 ?></div>
                            <div class="stat-label">Reputation</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Followers</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-value">0</div>
                            <div class="stat-label">Following</div>
                        </div>
                    </div>

                    <!-- Full Name -->
                    <div class="form-section">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input 
                            type="text" 
                            id="full_name" 
                            name="full_name" 
                            class="form-input" 
                            value="<?= htmlspecialchars($user['full_name'] ?? '') ?>"
                            placeholder="Enter your full name"
                        >
                    </div>

                    <!-- Username (Read-only) -->
                    <div class="form-section">
                        <label for="username" class="form-label">Username</label>
                        <input 
                            type="text" 
                            id="username" 
                            class="form-input" 
                            value="<?= htmlspecialchars($user['username']) ?>"
                            readonly
                            style="background: #f1f5f9; cursor: not-allowed;"
                        >
                        <span class="form-hint">Username cannot be changed</span>
                    </div>

                    <!-- Bio -->
                    <div class="form-section">
                        <label for="bio" class="form-label">Bio</label>
                        <textarea 
                            id="bio" 
                            name="bio" 
                            class="form-textarea"
                            placeholder="Tell us about yourself..."
                        ><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                        <span class="form-hint">Brief description for your profile</span>
                    </div>

                    <!-- Location -->
                    <div class="form-section">
                        <label for="location" class="form-label">Location</label>
                        <input 
                            type="text" 
                            id="location" 
                            name="location" 
                            class="form-input" 
                            value="<?= htmlspecialchars($user['location'] ?? '') ?>"
                            placeholder="City, Country"
                        >
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <a href="<?= BASE_URL ?>/profile" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-save">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const preview = document.getElementById('avatar-preview');
            const initial = document.getElementById('avatar-initial');
            
            // Remove initial if exists
            if (initial) {
                initial.remove();
            }
            
            // Check if img already exists
            let img = document.getElementById('avatar-img');
            if (!img) {
                img = document.createElement('img');
                img.id = 'avatar-img';
                img.style.width = '100%';
                img.style.height = '100%';
                img.style.objectFit = 'cover';
                preview.insertBefore(img, preview.firstChild);
            }
            
            img.src = e.target.result;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
