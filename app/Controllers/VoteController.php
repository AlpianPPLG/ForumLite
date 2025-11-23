<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Vote;
use App\Models\Post;
use App\Models\Notification;

class VoteController extends Controller {
    public function vote() {
        if (!isset($_SESSION['user_id'])) {
            $this->json(['success' => false, 'message' => 'Unauthorized']);
            return;
        }

        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['post_id']) || empty($data['vote_type'])) {
            $this->json(['success' => false, 'message' => 'Invalid data']);
            return;
        }

        $voteModel = new Vote();
        $action = $voteModel->toggleVote($data['post_id'], $_SESSION['user_id'], $data['vote_type']);
        $newScore = $voteModel->getScore($data['post_id']);

        // Notify Post Owner if Upvoted
        if ($action === 'added' && $data['vote_type'] === 'UPVOTE') {
            $postModel = new Post();
            $post = $postModel->getById($data['post_id']);
            
            if ($post && $post['user_id'] != $_SESSION['user_id']) {
                $notifModel = new Notification();
                $notifModel->create($post['user_id'], $_SESSION['user_id'], 'VOTE', $post['topic_id'], 'liked your reply');
            }
        }

        $this->json([
            'success' => true,
            'action' => $action,
            'new_score' => $newScore
        ]);
    }
}
