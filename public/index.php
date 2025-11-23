<?php

session_start();

require_once __DIR__ . '/../app/Config/config.php';

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $base_dir = __DIR__ . '/../app/';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

use App\Core\Router;

$router = new Router();

// Define Routes
$router->add('GET', '/', 'HomeController', 'index');
$router->add('GET', '/login', 'AuthController', 'loginForm');
$router->add('POST', '/login', 'AuthController', 'login');
$router->add('GET', '/register', 'AuthController', 'registerForm');
$router->add('POST', '/register', 'AuthController', 'register');
$router->add('GET', '/logout', 'AuthController', 'logout');
$router->add('GET', '/profile', 'ProfileController', 'index');
$router->add('GET', '/profile/{id}', 'ProfileController', 'index');
$router->add('GET', '/profile/edit', 'ProfileController', 'edit');
$router->add('POST', '/profile/update', 'ProfileController', 'update');
$router->add('POST', '/profile/follow/{id}', 'ProfileController', 'follow');
$router->add('POST', '/profile/unfollow/{id}', 'ProfileController', 'unfollow');

// Notifications
$router->add('GET', '/notifications', 'NotificationController', 'index');
$router->add('GET', '/notifications', 'NotificationController', 'index');
$router->add('GET', '/api/notifications/count', 'NotificationController', 'count');

// Messages
$router->add('GET', '/messages', 'MessageController', 'index');
$router->add('GET', '/messages/chat/{id}', 'MessageController', 'chat');
$router->add('GET', '/messages/chat/{id}', 'MessageController', 'chat');
$router->add('POST', '/api/messages/send', 'MessageController', 'send');

// Communities
$router->add('GET', '/communities', 'CommunityController', 'index');
$router->add('GET', '/communities/create', 'CommunityController', 'create');
$router->add('POST', '/communities/store', 'CommunityController', 'store');
$router->add('GET', '/c/{name}', 'CommunityController', 'show');
$router->add('POST', '/communities/join/{id}', 'CommunityController', 'join');
$router->add('POST', '/communities/leave/{id}', 'CommunityController', 'leave');

$router->add('POST', '/api/report', 'ReportController', 'store');

$router->add('GET', '/admin', 'AdminController', 'index');

$router->add('GET', '/admin', 'AdminController', 'index');

// Feed
$router->add('GET', '/feed', 'FeedController', 'index');

// Topic Routes
$router->add('GET', '/topic/create', 'TopicController', 'create');
$router->add('POST', '/topic/create', 'TopicController', 'store');
$router->add('GET', '/topic/{id}', 'TopicController', 'show');
$router->add('GET', '/topic/edit/{id}', 'TopicController', 'edit');
$router->add('POST', '/topic/update/{id}', 'TopicController', 'update');
$router->add('GET', '/topic/delete/{id}', 'TopicController', 'delete');
$router->add('POST', '/topic/like/{id}', 'TopicController', 'like');

// API Routes (AJAX)
$router->add('POST', '/api/reply', 'ReplyController', 'store');
$router->add('POST', '/api/vote', 'VoteController', 'vote');

// Dispatch
$router->dispatch($_SERVER['REQUEST_URI'], $_SERVER['REQUEST_METHOD']);
