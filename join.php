<?php
require 'includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['ok' => false, 'message' => 'Please login first.']);
    exit;
}

$userId = $_SESSION['user_id'];
$clubId = (int)($_POST['club_id'] ?? 0);

$check = $pdo->prepare('SELECT id FROM clubs WHERE id = ?');
$check->execute([$clubId]);
if (!$check->fetch()) {
    echo json_encode(['ok' => false, 'message' => 'Club not found.']);
    exit;
}

$exists = $pdo->prepare('SELECT 1 FROM memberships WHERE user_id = ? AND club_id = ?');
$exists->execute([$userId, $clubId]);

if ($exists->fetch()) {
    $pdo->prepare('DELETE FROM memberships WHERE user_id = ? AND club_id = ?')->execute([$userId, $clubId]);
    echo json_encode(['ok' => true, 'joined' => false]);
} else {
    $pdo->prepare('INSERT INTO memberships (user_id, club_id) VALUES (?, ?)')->execute([$userId, $clubId]);
    echo json_encode(['ok' => true, 'joined' => true]);
}