document.addEventListener('DOMContentLoaded', function () {
    const replyForm = document.getElementById('reply-form');

    if (replyForm) {
        replyForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const content = document.getElementById('reply_content').value;
            const topicId = document.getElementById('topic_id').value;
            const submitBtn = replyForm.querySelector('button[type="submit"]');

            if (!content.trim()) return;

            // Disable button
            submitBtn.disabled = true;
            submitBtn.textContent = 'Posting...';

            fetch('/ForumLite/public/api/reply', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    topic_id: topicId,
                    content: content
                })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Append new post
                        const postsContainer = document.getElementById('posts-container');
                        const newPost = createPostElement(data.post);
                        postsContainer.appendChild(newPost);

                        // Clear form
                        document.getElementById('reply_content').value = '';

                        // Update count
                        const countSpan = document.getElementById('reply-count');
                        countSpan.textContent = parseInt(countSpan.textContent) + 1;
                    } else {
                        alert(data.message || 'Error posting reply');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred');
                })
                .finally(() => {
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Post Reply';
                });
        });
    }

    // Voting Logic
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('vote-btn')) {
            const btn = e.target;
            const postId = btn.dataset.postId;
            const type = btn.dataset.type;
            const scoreSpan = btn.parentElement.querySelector('.vote-score');

            fetch('/ForumLite/public/api/vote', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ post_id: postId, vote_type: type })
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        scoreSpan.textContent = data.new_score;
                        // Optional: Toggle active class on button
                    } else {
                        if (data.message === 'Unauthorized') {
                            window.location.href = '/ForumLite/public/login';
                        } else {
                            alert(data.message);
                        }
                    }
                });
        }
    });
});

function createPostElement(post) {
    const div = document.createElement('div');
    div.className = 'card';
    div.style.padding = 'var(--spacing-lg)';
    div.style.marginTop = 'var(--spacing-md)'; // Add margin for spacing

    const date = new Date().toLocaleDateString('en-US', {
        year: 'numeric', month: 'short', day: 'numeric',
        hour: 'numeric', minute: 'numeric', hour12: true
    });

    div.innerHTML = `
        <div style="display: flex; justify-content: space-between; margin-bottom: var(--spacing-md);">
            <div style="display: flex; align-items: center; gap: var(--spacing-sm);">
                <div style="width: 32px; height: 32px; background: #e2e8f0; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; color: var(--text-primary);">
                    ${post.username.charAt(0).toUpperCase()}
                </div>
                <div>
                    <div style="font-weight: 600;">${post.username}</div>
                    <div style="font-size: 0.75rem; color: var(--text-secondary);">${date}</div>
                </div>
            </div>
        </div>
        <div class="post-content">
            ${escapeHtml(post.content).replace(/\n/g, '<br>')}
        </div>
        <div style="margin-top: var(--spacing-md); display: flex; gap: var(--spacing-sm); align-items: center;">
            <button class="btn btn-outline" style="padding: 4px 8px; font-size: 0.75rem;">Upvote</button>
            <span style="font-weight: 600; color: var(--text-secondary);">0</span>
            <button class="btn btn-outline" style="padding: 4px 8px; font-size: 0.75rem;">Downvote</button>
        </div>
    `;
    return div;
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
