<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Community;
use App\Models\Topic;

class CommunityController extends Controller {
    public function index() {
        $commModel = new Community();
        $communities = $commModel->getAll();

        $this->view('communities/index', [
            'title' => 'Communities',
            'communities' => $communities
        ]);
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $this->view('communities/create', ['title' => 'Create Community']);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $name = preg_replace('/[^a-zA-Z0-9_]/', '', $_POST['name']); // Sanitize slug
        
        $data = [
            'name' => $name,
            'title' => $_POST['title'],
            'description' => $_POST['description'],
            'creator_id' => $_SESSION['user_id']
        ];

        $commModel = new Community();
        if ($commModel->create($data)) {
            $this->redirect('/c/' . $name);
        } else {
            // Handle error (e.g. duplicate name)
            $this->redirect('/communities/create');
        }
    }

    public function show($name) {
        $commModel = new Community();
        $community = $commModel->getByName($name);

        if (!$community) {
            http_response_code(404);
            echo "Community not found";
            return;
        }

        $topicModel = new Topic();
        // We need to update getFeed to support community_id
        $topics = $topicModel->getFeed(['community_id' => $community['id']]);
        
        $isMember = isset($_SESSION['user_id']) ? $commModel->isMember($community['id'], $_SESSION['user_id']) : false;
        $memberCount = $commModel->getMemberCount($community['id']);

        $this->view('communities/show', [
            'title' => $community['title'],
            'community' => $community,
            'topics' => $topics,
            'isMember' => $isMember,
            'memberCount' => $memberCount
        ]);
    }

    public function join($id) {
        if (!isset($_SESSION['user_id'])) $this->json(['success' => false]);

        $commModel = new Community();
        $success = $commModel->join($id, $_SESSION['user_id']);
        $this->json(['success' => $success]);
    }

    public function leave($id) {
        if (!isset($_SESSION['user_id'])) $this->json(['success' => false]);

        $commModel = new Community();
        $success = $commModel->leave($id, $_SESSION['user_id']);
        $this->json(['success' => $success]);
    }
}
