// Check notifications every 30 seconds
function checkNotifications() {
    fetch('/ForumLite/public/api/notifications/count')
        .then(res => res.json())
        .then(data => {
            const badge = document.getElementById('notif-badge');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        });
}

if (document.getElementById('notif-badge')) {
    checkNotifications();
    setInterval(checkNotifications, 30000);
}
