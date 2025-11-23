<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main style="height: calc(100vh - 140px); display: flex; flex-direction: column;">
    <div class="container" style="flex: 1; display: flex; flex-direction: column; max-width: 800px;">
        
        <!-- Chat Header -->
        <div class="card" style="padding: var(--spacing-md); margin-bottom: var(--spacing-md); display: flex; align-items: center; gap: var(--spacing-md);">
            <a href="<?= BASE_URL ?>/messages" class="btn btn-outline" style="padding: 4px 8px;">&larr;</a>
            <div style="width: 40px; height: 40px; background: #e2e8f0; border-radius: 50%; overflow: hidden; display: flex; align-items: center; justify-content: center;">
                <?php if (!empty($contact['avatar']) && $contact['avatar'] !== 'default.png'): ?>
                    <img src="<?= BASE_URL ?>/uploads/avatars/<?= htmlspecialchars($contact['avatar']) ?>" style="width: 100%; height: 100%; object-fit: cover;">
                <?php else: ?>
                    <span style="font-weight: 700; color: var(--text-secondary);"><?= strtoupper(substr($contact['username'], 0, 1)) ?></span>
                <?php endif; ?>
            </div>
            <h3 style="margin: 0;"><?= htmlspecialchars($contact['username']) ?></h3>
        </div>

        <!-- Messages Area -->
        <div id="chat-box" class="card" style="flex: 1; overflow-y: auto; padding: var(--spacing-md); display: flex; flex-direction: column; gap: var(--spacing-sm); margin-bottom: var(--spacing-md);">
            <?php foreach ($messages as $msg): ?>
                <?php $isMe = $msg['sender_id'] == $_SESSION['user_id']; ?>
                <div style="align-self: <?= $isMe ? 'flex-end' : 'flex-start' ?>; max-width: 70%;">
                    <div style="background: <?= $isMe ? 'var(--primary-color)' : '#f1f5f9' ?>; color: <?= $isMe ? 'white' : 'var(--text-primary)' ?>; padding: 8px 12px; border-radius: 12px; border-bottom-<?= $isMe ? 'right' : 'left' ?>-radius: 2px;">
                        <?= nl2br(htmlspecialchars($msg['content'])) ?>
                    </div>
                    <div style="font-size: 0.7rem; color: var(--text-secondary); text-align: <?= $isMe ? 'right' : 'left' ?>; margin-top: 2px;">
                        <?= date('g:i a', strtotime($msg['created_at'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Input Area -->
        <div class="card" style="padding: var(--spacing-md);">
            <form id="chat-form" style="display: flex; gap: var(--spacing-md);">
                <input type="hidden" id="receiver_id" value="<?= $contact['id'] ?>">
                <input type="text" id="message_content" class="form-control" placeholder="Type a message..." autocomplete="off" required>
                <button type="submit" class="btn btn-primary">Send</button>
            </form>
        </div>
    </div>
</main>

<script>
    const chatBox = document.getElementById('chat-box');
    chatBox.scrollTop = chatBox.scrollHeight;

    document.getElementById('chat-form').addEventListener('submit', function(e) {
        e.preventDefault();
        const content = document.getElementById('message_content').value;
        const receiverId = document.getElementById('receiver_id').value;
        
        if (!content.trim()) return;

        fetch('<?= BASE_URL ?>/api/messages/send', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ receiver_id: receiverId, content: content })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Append message locally
                const div = document.createElement('div');
                div.style.alignSelf = 'flex-end';
                div.style.maxWidth = '70%';
                div.innerHTML = `
                    <div style="background: var(--primary-color); color: white; padding: 8px 12px; border-radius: 12px; border-bottom-right-radius: 2px;">
                        ${escapeHtml(content)}
                    </div>
                    <div style="font-size: 0.7rem; color: var(--text-secondary); text-align: right; margin-top: 2px;">
                        Just now
                    </div>
                `;
                chatBox.appendChild(div);
                chatBox.scrollTop = chatBox.scrollHeight;
                document.getElementById('message_content').value = '';
            }
        });
    });

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
