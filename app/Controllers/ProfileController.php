<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Topic;
use App\Models\Follow;
use App\Models\Notification;

class ProfileController extends Controller {
    public function index($id = null) {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        // If no ID provided, show current user's profile
        $targetUserId = $id ? $id : $_SESSION['user_id'];
        $isOwnProfile = ($targetUserId == $_SESSION['user_id']);

        $userModel = new User();
        $topicModel = new Topic();
        $followModel = new Follow();
        
        $user = $userModel->getById($targetUserId);
        
        if (!$user) {
            http_response_code(404);
            echo "User not found";
            return;
        }

        $topics = $topicModel->getByUserId($targetUserId);
        $followersCount = $followModel->getFollowersCount($targetUserId);
        $followingCount = $followModel->getFollowingCount($targetUserId);
        $isFollowing = $isOwnProfile ? false : $followModel->isFollowing($_SESSION['user_id'], $targetUserId);

        $this->view('profile/index', [
            'title' => $user['username'] . "'s Profile",
            'user' => $user,
            'topics' => $topics,
            'isOwnProfile' => $isOwnProfile,
            'followersCount' => $followersCount,
            'followingCount' => $followingCount,
            'isFollowing' => $isFollowing
        ]);
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $userModel = new User();
        $user = $userModel->getById($_SESSION['user_id']);

        $this->view('profile/edit', [
            'title' => 'Edit Profile',
            'user' => $user
        ]);
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $data = [
            'full_name' => $_POST['full_name'],
            'bio' => $_POST['bio'],
            'location' => $_POST['location']
        ];

        // Handle Avatar Upload
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../../public/uploads/avatars/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $fileExt = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (in_array($fileExt, $allowed)) {
                $fileName = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $fileExt;
                if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . $fileName)) {
                    $data['avatar'] = $fileName;
                }
            }
        }

        $userModel = new User();
        if ($userModel->updateProfile($_SESSION['user_id'], $data)) {
            $this->redirect('/profile');
        } else {
            $this->redirect('/profile/edit');
        }
    }

    public function follow($id) {
        if (!isset($_SESSION['user_id'])) $this->json(['success' => false]);

        $followModel = new Follow();
        $success = $followModel->follow($_SESSION['user_id'], $id);
        
        if ($success) {
            $notifModel = new Notification();
            $notifModel->create($id, $_SESSION['user_id'], 'FOLLOW', 0, 'started following you');
        }

        $this->json(['success' => $success]);
    }

    public function unfollow($id) {
        if (!isset($_SESSION['user_id'])) $this->json(['success' => false]);

        $followModel = new Follow();
        $success = $followModel->unfollow($_SESSION['user_id'], $id);
        
        $this->json(['success' => $success]);
    }
}
