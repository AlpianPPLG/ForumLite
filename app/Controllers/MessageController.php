<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Message;
use App\Models\User;

class MessageController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $msgModel = new Message();
        $conversations = $msgModel->getConversations($_SESSION['user_id']);

        $this->view('messages/index', [
            'title' => 'Messages',
            'conversations' => $conversations
        ]);
    }

    public function chat($contactId) {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $msgModel = new Message();
        $userModel = new User();

        $contact = $userModel->getById($contactId);
        if (!$contact) {
            $this->redirect('/messages');
        }

        // Mark as read
        $msgModel->markAsRead($_SESSION['user_id'], $contactId);

        $messages = $msgModel->getMessages($_SESSION['user_id'], $contactId);

        $this->view('messages/chat', [
            'title' => 'Chat with ' . $contact['username'],
            'contact' => $contact,
            'messages' => $messages
        ]);
    }

    public function send() {
        if (!isset($_SESSION['user_id'])) $this->json(['success' => false]);

        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['receiver_id']) || empty($data['content'])) {
            $this->json(['success' => false]);
            return;
        }

        $msgModel = new Message();
        $success = $msgModel->send($_SESSION['user_id'], $data['receiver_id'], $data['content']);

        $this->json(['success' => $success]);
    }
}
