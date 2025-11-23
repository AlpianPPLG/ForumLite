<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <div class="container">
        <div class="card" style="max-width: 600px; margin: 0 auto;">
            <h2 style="margin-bottom: var(--spacing-lg);">Create a Community</h2>
            
            <form action="<?= BASE_URL ?>/communities/store" method="POST">
                <div class="form-group">
                    <label for="name" class="form-label">Name (Slug)</label>
                    <div style="display: flex; align-items: center;">
                        <span style="padding: var(--spacing-sm); background: #f1f5f9; border: 1px solid var(--border-color); border-right: none; border-radius: var(--radius-md) 0 0 var(--radius-md); color: var(--text-secondary);">c/</span>
                        <input type="text" id="name" name="name" class="form-control" style="border-radius: 0 var(--radius-md) var(--radius-md) 0;" placeholder="programming" required pattern="[a-zA-Z0-9_]+" title="Letters, numbers, and underscores only">
                    </div>
                    <small style="color: var(--text-secondary);">No spaces, special characters. This will be the URL.</small>
                </div>

                <div class="form-group">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="Programming Enthusiasts" required>
                </div>

                <div class="form-group">
                    <label for="description" class="form-label">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="4" placeholder="What is this community about?" required></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: var(--spacing-md);">
                    <a href="<?= BASE_URL ?>/communities" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">Create Community</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
