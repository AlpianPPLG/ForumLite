<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Topic;

class HomeController extends Controller {
    public function index() {
        $userModel = new User();
        $topicModel = new Topic();

        $data = [
            'title' => 'Home',
            'total_users' => $userModel->countUsers(),
            'total_topics' => $topicModel->countTopics(),
            'recent_topics' => $topicModel->getRecentTopics()
        ];

        $this->view('home/index', $data);
    }
}
