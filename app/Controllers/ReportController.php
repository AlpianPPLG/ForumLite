<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Report;

class ReportController extends Controller {
    public function store() {
        if (!isset($_SESSION['user_id'])) $this->json(['success' => false, 'message' => 'Unauthorized']);

        $data = json_decode(file_get_contents('php://input'), true);

        $reportData = [
            'reporter_id' => $_SESSION['user_id'],
            'reported_user_id' => $data['reported_user_id'] ?? null,
            'topic_id' => $data['topic_id'] ?? null,
            'post_id' => $data['post_id'] ?? null,
            'reason' => $data['reason'],
            'details' => $data['details'] ?? ''
        ];

        $reportModel = new Report();
        $success = $reportModel->create($reportData);

        $this->json(['success' => $success]);
    }
}
