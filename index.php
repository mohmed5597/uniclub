<?php
require 'includes/db.php';
$pageTitle = 'Uniclub';
$pageScript = 'index.js';

$clubs = $pdo->query('SELECT id, name, img FROM clubs ORDER BY id')->fetchAll();
$joined = [];
if (isset($_SESSION['user_id'])) {
    $stmt = $pdo->prepare('SELECT club_id FROM memberships WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $joined = $stmt->fetchAll(PDO::FETCH_COLUMN);
}

include 'includes/header.php';
?>
    <main>
        <h2>Clubs</h2>
        <div class="clubs-container">
        <?php foreach ($clubs as $club): ?>
            <?php $isJoined = in_array($club['id'], $joined); ?>
            <div class="club">
                <a href="club.php?id=<?= (int)$club['id'] ?>">
                    <img class="club-image" src="imgs/<?= htmlspecialchars($club['img']) ?>">
                    <h5><?= htmlspecialchars($club['name']) ?></h5>
                </a>
                <button class="Join<?= $isJoined ? ' joined' : '' ?>" data-club-id="<?= (int)$club['id'] ?>">
                    <?= $isJoined ? 'Joined' : 'Join' ?>
                </button>
            </div>
        <?php endforeach; ?>
        </div>
    </main>
<?php include 'includes/footer.php'; ?>