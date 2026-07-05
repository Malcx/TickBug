<?php
// api/users/search.php
// User search API endpoint (used when adding users to a project)

// Include helper functions
require_once '../../includes/helpers.php';

// Start session
startSession();

// Check if user is logged in
if (!isLoggedIn()) {
    $response = ['success' => false, 'message' => 'You must be logged in to search users.'];
    sendJsonResponse($response);
}

// Get search term
$term = isset($_GET['term']) ? trim($_GET['term']) : '';

// Require a minimum length to avoid dumping the whole user list
if (strlen($term) < 2) {
    sendJsonResponse(['success' => true, 'users' => []]);
}

// Search users
$users = searchUsers($term, 10);

sendJsonResponse(['success' => true, 'users' => $users]);
