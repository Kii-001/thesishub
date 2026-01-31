<?php
require_once '../config/config.php';
requireLogin();

if ($_SESSION['role'] != 'admin') {
    die(json_encode(['error' => 'Unauthorized']));
}

// Get counts
require_once '../models/ProposalModel.php';
$proposalModel = new ProposalModel();

$pendingProposals = $proposalModel->getAllProposals();
$pendingCount = 0;
$revisionCount = 0;
$unassignedCount = 0;

foreach ($pendingProposals as $proposal) {
    if ($proposal['status'] == 'pending') $pendingCount++;
    if ($proposal['status'] == 'revisi') $revisionCount++;
    if (!$proposal['dosen_pembimbing_id']) $unassignedCount++;
}

$totalNotifications = $pendingCount + $revisionCount + $unassignedCount;

// Check if there's a notification session
session_start();
$lastNotificationCount = $_SESSION['last_notification_count'] ?? 0;
$newNotifications = $totalNotifications - $lastNotificationCount;

// Update session
$_SESSION['last_notification_count'] = $totalNotifications;

// Return data
echo json_encode([
    'total_notifications' => $totalNotifications,
    'new_notifications' => $newNotifications > 0 ? $newNotifications : 0,
    'pending_count' => $pendingCount,
    'revision_count' => $revisionCount,
    'unassigned_count' => $unassignedCount
]);
?>