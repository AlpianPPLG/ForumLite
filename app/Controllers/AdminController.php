<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Topic;

class AdminController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'ADMIN') {
            $this->redirect('/');
        }

        $userModel = new User();
        $topicModel = new Topic();

        // In a real app, we would have more specific admin methods
        // For now reusing existing ones + we might need a method to get all topics for moderation
        
        $data = [
            'title' => 'Admin Dashboard',
            'total_users' => $userModel->countUsers(),
            'total_topics' => $topicModel->countTopics(),
            'recent_topics' => $topicModel->getRecentTopics(10)
        ];

        $this->view('admin/dashboard', $data);
    }
}
