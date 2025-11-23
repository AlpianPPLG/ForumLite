<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <div class="container">
        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <div style="margin-bottom: var(--spacing-xl);">
                <h2>Create New Topic</h2>
                <p style="color: var(--text-secondary);">Start a discussion with the community</p>
            </div>

            <form action="<?= BASE_URL ?>/topic/create" method="POST">
                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <select name="category_id" id="category" class="form-control" required>
                        <option value="">Select a category...</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>"><?= htmlspecialchars($category['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title" class="form-label">Topic Title</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="What's this discussion about?" required>
                </div>

                <div class="form-group">
                    <label for="content" class="form-label">Content</label>
                    <textarea id="content" name="content" class="form-control" rows="10" placeholder="Write your post here..." required></textarea>
                    <p style="font-size: 0.875rem; color: var(--text-secondary); margin-top: var(--spacing-xs);">
                        Basic HTML tags are allowed: &lt;b&gt;, &lt;i&gt;, &lt;u&gt;, &lt;p&gt;, &lt;br&gt;
                    </p>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: var(--spacing-md);">
                    <a href="<?= BASE_URL ?>/" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Topic</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
