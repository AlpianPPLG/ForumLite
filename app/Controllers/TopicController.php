<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Topic;
use App\Models\Category;
use App\Models\Post;

class TopicController extends Controller {
    public function create() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $this->view('topics/create', [
            'title' => 'Create New Topic',
            'categories' => $categories
        ]);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $topicModel = new Topic();
        
        $data = [
            'user_id' => $_SESSION['user_id'],
            'category_id' => $_POST['category_id'],
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'community_id' => $_POST['community_id'] ?? null
        ];

        $topicId = $topicModel->create($data);

        if ($topicId) {
            // Create initial post
            $postModel = new Post();
            $postModel->create([
                'topic_id' => $topicId,
                'user_id' => $_SESSION['user_id'],
                'content' => $_POST['content']
            ]);

            // Handle Media Upload
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $mediaModel = new \App\Models\Media();
                $mediaId = $mediaModel->upload($_FILES['image'], $_SESSION['user_id']);
                if ($mediaId) {
                    $mediaModel->linkToTopic($mediaId, $topicId);
                }
            }

            if (isset($_POST['community_id'])) {
                // Redirect back to community
                $commModel = new \App\Models\Community();
                $comm = $commModel->getById($_POST['community_id']);
                $this->redirect('/c/' . $comm['name']);
                return;
            }

            $this->redirect('/feed');
        } else {
            // Handle error
            $this->redirect('/topic/create');
        }
    }

    public function show($id) {
        $topicModel = new Topic();
        $postModel = new Post();

        $topic = $topicModel->getById($id);
        
        if (!$topic) {
            http_response_code(404);
            echo "Topic not found";
            return;
        }

        $posts = $postModel->getByTopicId($id);

        $this->view('topics/show', [
            'title' => $topic['title'],
            'topic' => $topic,
            'posts' => $posts
        ]);
    }

    public function edit($id) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $topicModel = new Topic();
        $topic = $topicModel->getById($id);

        // Check ownership or admin
        if (!$topic || ($topic['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'ADMIN')) {
            $this->redirect('/feed');
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getAll();

        $this->view('topics/edit', [
            'title' => 'Edit Topic',
            'topic' => $topic,
            'categories' => $categories
        ]);
    }

    public function update($id) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $topicModel = new Topic();
        $topic = $topicModel->getById($id);

        if (!$topic || ($topic['user_id'] != $_SESSION['user_id'] && $_SESSION['role'] !== 'ADMIN')) {
            $this->redirect('/feed');
        }

        $data = [
            'title' => $_POST['title'],
            'content' => $_POST['content'],
            'category_id' => $_POST['category_id'],
            'user_id' => $topic['user_id'] // Keep original owner
        ];

        if ($topicModel->update($id, $data)) {
            $this->redirect('/topic/' . $id);
        } else {
            // Error handling
            $this->redirect('/topic/edit/' . $id);
        }
    }

    public function delete($id) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $topicModel = new Topic();
        $topic = $topicModel->getById($id);

        if (!$topic) {
            $this->redirect('/feed');
        }

        if ($_SESSION['role'] === 'ADMIN') {
            $topicModel->deleteByAdmin($id);
        } else if ($topic['user_id'] == $_SESSION['user_id']) {
            $topicModel->delete($id, $_SESSION['user_id']);
        } else {
            $this->redirect('/feed'); // Unauthorized
        }

        $this->redirect('/feed');
    }

    public function like($id) {
        if (!isset($_SESSION['user_id'])) $this->json(['success' => false]);

        $topicModel = new Topic();
        $liked = $topicModel->toggleLike($id, $_SESSION['user_id']);
        
        // Notify if liked
        if ($liked) {
            $topic = $topicModel->getById($id);
            if ($topic && $topic['user_id'] != $_SESSION['user_id']) {
                // Use Notification model (need to import it at top)
                $notifModel = new \App\Models\Notification();
                $notifModel->create($topic['user_id'], $_SESSION['user_id'], 'VOTE', $id, 'liked your topic');
            }
        }

        $this->json(['success' => true, 'liked' => $liked]);
    }
}
