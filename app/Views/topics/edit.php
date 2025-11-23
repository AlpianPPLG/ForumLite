<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main>
    <div class="container">
        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <div style="margin-bottom: var(--spacing-xl);">
                <h2>Edit Topic</h2>
            </div>

            <form action="<?= BASE_URL ?>/topic/update/<?= $topic['id'] ?>" method="POST">
                <div class="form-group">
                    <label for="category" class="form-label">Category</label>
                    <select name="category_id" id="category" class="form-control" required>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category['id'] ?>" <?= $category['id'] == $topic['category_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="title" class="form-label">Topic Title</label>
                    <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($topic['title']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="content" class="form-label">Content</label>
                    <textarea id="content" name="content" class="form-control" rows="10" required><?= htmlspecialchars($topic['content']) ?></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: var(--spacing-md);">
                    <a href="<?= BASE_URL ?>/topic/<?= $topic['id'] ?>" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Topic</button>
                </div>
            </form>
        </div>
    </div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
