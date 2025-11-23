<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Post;
use App\Models\Vote;
use App\Models\Notification;
use App\Models\Topic;

class ReplyController extends Controller {
    public function store() {
        if (!isset($_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['content']) || empty($data['topic_id'])) {
            $this->json(['success' => false, 'message' => 'Content is required']);
            return;
        }

        $postModel = new Post();
        $postId = $postModel->create([
            'topic_id' => $data['topic_id'],
            'user_id' => $_SESSION['user_id'],
            'content' => $data['content']
        ]);

        if ($postId) {
            $post = $postModel->getById($postId);

            // Notify Topic Owner
            $topicModel = new Topic();
            $topic = $topicModel->getById($data['topic_id']);
            
            if ($topic && $topic['user_id'] != $_SESSION['user_id']) {
                $notifModel = new Notification();
                $notifModel->create($topic['user_id'], $_SESSION['user_id'], 'REPLY', $data['topic_id'], 'replied to your topic: ' . substr($topic['title'], 0, 20) . '...');
            }

            $this->json([
                'success' => true, 
                'post' => $post,
                'message' => 'Reply posted successfully'
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Failed to post reply']);
        }
    }
}
