<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Notification;

class NotificationController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $notifModel = new Notification();
        $notifications = $notifModel->getByUser($_SESSION['user_id']);
        
        // Mark as read when viewing
        $notifModel->markAsRead($_SESSION['user_id']);

        $this->view('notifications/index', [
            'title' => 'Notifications',
            'notifications' => $notifications
        ]);
    }

    public function count() {
        if (!isset($_SESSION['user_id'])) {
            $this->json(['count' => 0]);
            return;
        }

        $notifModel = new Notification();
        $count = $notifModel->getUnreadCount($_SESSION['user_id']);
        $this->json(['count' => $count]);
    }
}
