<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Topic;
use App\Models\Category;

class FeedController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $topicModel = new Topic();
        $categoryModel = new Category();

        $filters = [
            'search' => $_GET['search'] ?? '',
            'category_id' => $_GET['category'] ?? '',
            'sort' => $_GET['sort'] ?? 'newest',
            'user_id' => $_GET['user_id'] ?? '',
            'following_only' => ($_GET['tab'] ?? '') === 'following',
            'current_user_id' => $_SESSION['user_id']
        ];

        $topics = $topicModel->getFeed($filters);
        $categories = $categoryModel->getAll();

        $this->view('feed/index', [
            'title' => 'Feed',
            'topics' => $topics,
            'categories' => $categories,
            'filters' => $filters
        ]);
    }
}
