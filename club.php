<?php
require 'includes/db.php';

$clubId = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, name, img, description, created_by FROM clubs WHERE id = ?');
$stmt->execute([$clubId]);
$club = $stmt->fetch();

if (!$club) {
    http_response_code(404);
    $pageTitle = 'Club not found';
    include 'includes/header.php';
    echo '<main><h2>Club not found</h2><p><a href="index.php">Back to home</a></p></main>';
    include 'includes/footer.php';
    exit;
}

$count = $pdo->prepare('SELECT COUNT(*) FROM memberships WHERE club_id = ?');
$count->execute([$clubId]);
$memberCount = $count->fetchColumn();

$isJoined = false;
if (isset($_SESSION['user_id'])) {
    $check = $pdo->prepare('SELECT 1 FROM memberships WHERE user_id = ? AND club_id = ?');
    $check->execute([$_SESSION['user_id'], $clubId]);
    $isJoined = (bool)$check->fetch();
}
$postError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = trim($_POST['content'] ?? '');

    if (!isset($_SESSION['user_id'])) {
        $postError = 'Please login to post.';
    } elseif (!$isJoined) {
        $postError = 'Join this club to post.';
    } elseif ($content === '' || mb_strlen($content) > 2000) {
        $postError = 'Post must be between 1 and 2000 characters.';
    } else {
        $ins = $pdo->prepare('INSERT INTO posts (club_id, user_id, content) VALUES (?, ?, ?)');
        $ins->execute([$clubId, $_SESSION['user_id'], $content]);
        header('Location: club.php?id=' . $clubId);
        exit;
    }
}

$postsStmt = $pdo->prepare(
    'SELECT p.id, p.user_id, p.content, p.created_at, u.username
     FROM posts p JOIN users u ON u.id = p.user_id
     WHERE p.club_id = ?
     ORDER BY p.created_at DESC'
);
$postsStmt->execute([$clubId]);
$posts = $postsStmt->fetchAll();
$pageTitle = $club['name'];
$pageScript = 'index.js';
include 'includes/header.php';
?>
    <main>
        <img class="club-image" src="imgs/<?= htmlspecialchars($club['img']) ?>" alt="">
        <h2><?= htmlspecialchars($club['name']) ?></h2>
        <p><?= $memberCount ?> member<?= $memberCount == 1 ? '' : 's' ?></p>
        <p><?= nl2br(htmlspecialchars($club['description'] ?? 'No description yet.')) ?></p>

        <button class="Join<?= $isJoined ? ' joined' : '' ?>" data-club-id="<?= (int)$club['id'] ?>">
            <?= $isJoined ? 'Joined' : 'Join' ?>
        </button>
        <h3>Posts</h3>

<?php if ($postError): ?>
    <p><?= htmlspecialchars($postError) ?></p>
<?php endif; ?>

<?php if ($isJoined): ?>
    <form method="post" class="post-form">
        <textarea name="content" rows="3" maxlength="2000" placeholder="Write something for the club..." required></textarea>
        <br>
        <button type="submit" class="postBtn">Post</button>
    </form>
    <?php if ($isJoined): ?>
    <p><a href="add_event.php?club_id=<?= (int)$club['id'] ?>">+ Add an event</a></p>
<?php endif; ?>
<?php else: ?>
    <p>Join this club to write posts.</p>
<?php endif; ?>

<?php if (!$posts): ?>
    <p>No posts yet.</p>
<?php endif; ?>

<?php foreach ($posts as $post): ?>
    <div class="post">
        <strong><?= htmlspecialchars($post['username']) ?></strong>
        <small><?= htmlspecialchars($post['created_at']) ?></small>
        <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
        <?php
$me = $_SESSION['user_id'] ?? null;
$canDelete = $me !== null && (
    (int)$post['user_id'] === (int)$me ||
    ($club['created_by'] !== null && (int)$club['created_by'] === (int)$me)
);
?>
<?php if ($canDelete): ?>
    <form method="post" action="delete_post.php" onsubmit="return confirm('Delete this post?');">
        <input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>">
        <button type="submit" class="Join joined">Delete</button>
    </form>
<?php endif; ?>
    </div>
<?php endforeach; ?>
    </main>
<?php include 'includes/footer.php'; ?>