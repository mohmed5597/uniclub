<?php
require 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$postId = (int)($_POST['post_id'] ?? 0);

$stmt = $pdo->prepare(
    'SELECT p.id, p.user_id, p.club_id, c.created_by AS club_owner
     FROM posts p JOIN clubs c ON c.id = p.club_id
     WHERE p.id = ?'
);
$stmt->execute([$postId]);
$post = $stmt->fetch();

if ($post) {
    $me = (int)$_SESSION['user_id'];
    $isAuthor = ((int)$post['user_id'] === $me);
    $isClubOwner = ($post['club_owner'] !== null && (int)$post['club_owner'] === $me);

    if ($isAuthor || $isClubOwner) {
        $pdo->prepare('DELETE FROM posts WHERE id = ?')->execute([$postId]);
    }
    header('Location: club.php?id=' . (int)$post['club_id']);
    exit;
}

header('Location: index.php');
exit;