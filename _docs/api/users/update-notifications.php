<?php
// api/users/update-notifications.php
// Update per-project notification preferences for the current user

// Include helper functions
require_once '../../includes/helpers.php';

// Start session
startSession();

// Check if user is logged in
if (!isLoggedIn()) {
    $response = ['success' => false, 'message' => 'You must be logged in to update notification preferences.'];
    sendJsonResponse($response);
}

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $response = ['success' => false, 'message' => 'Invalid request method.'];
    sendJsonResponse($response);
}

// Get current user ID
$userId = getCurrentUserId();

// Get form data
$projectIds = isset($_POST['project_ids']) && is_array($_POST['project_ids']) ? $_POST['project_ids'] : [];
$preferences = isset($_POST['preferences']) && is_array($_POST['preferences']) ? $_POST['preferences'] : [];

if (empty($projectIds)) {
    sendJsonResponse(['success' => false, 'message' => 'No projects to update.']);
}

$preferenceKeys = [
    'ticket_assigned',
    'ticket_status_changed',
    'ticket_commented',
    'deliverable_created',
    'project_user_added'
];

$errors = [];

foreach ($projectIds as $projectId) {
    $projectId = (int)$projectId;

    if ($projectId < 1) {
        continue;
    }

    // Unchecked checkboxes are not submitted, so absence means false
    $projectPreferences = isset($preferences[$projectId]) && is_array($preferences[$projectId])
        ? $preferences[$projectId]
        : [];

    $newPreferences = [];
    foreach ($preferenceKeys as $key) {
        $newPreferences[$key] = !empty($projectPreferences[$key]);
    }

    // updateProjectNotificationPreferences verifies project membership
    $result = updateProjectNotificationPreferences($projectId, $userId, $newPreferences);

    if (!$result['success']) {
        $errors[] = 'Project #' . $projectId . ': ' . $result['message'];
    }
}

if (!empty($errors)) {
    sendJsonResponse(['success' => false, 'message' => implode(' ', $errors)]);
}

sendJsonResponse(['success' => true, 'message' => 'Notification preferences updated successfully.']);
