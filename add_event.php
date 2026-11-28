<?php
require 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$clubId = (int)($_GET['club_id'] ?? $_POST['club_id'] ?? 0);

$stmt = $pdo->prepare('SELECT id, name FROM clubs WHERE id = ?');
$stmt->execute([$clubId]);
$club = $stmt->fetch();

$member = $pdo->prepare('SELECT 1 FROM memberships WHERE user_id = ? AND club_id = ?');
$member->execute([$_SESSION['user_id'], $clubId]);

if (!$club || !$member->fetch()) {
    http_response_code(403);
    $pageTitle = 'Not allowed';
    include 'includes/header.php';
    echo '<main><h2>Not allowed</h2><p>You must be a member of this club to add events.</p><p><a href="index.php">Back to home</a></p></main>';
    include 'includes/footer.php';
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $_POST['event_date'] ?? '');

    if (mb_strlen($title) < 3 || mb_strlen($title) > 100) {
        $error = 'Title must be 3-100 characters.';
    } elseif (mb_strlen($description) > 1000 || mb_strlen($location) > 100) {
        $error = 'Description or location is too long.';
    } elseif (!$date) {
        $error = 'Choose a valid date and time.';
    } elseif ($date < new DateTime()) {
        $error = 'The event must be in the future.';
    } else {
        $ins = $pdo->prepare(
            'INSERT INTO events (club_id, created_by, title, description, event_date, location)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ins->execute([$clubId, $_SESSION['user_id'], $title, $description, $date->format('Y-m-d H:i:s'), $location]);
        header('Location: events.php');
        exit;
    }
}

$pageTitle = 'Add Event';
include 'includes/header.php';
?>
    <main>
        <h2>Add an event for <?= htmlspecialchars($club['name']) ?></h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="club_id" value="<?= (int)$clubId ?>">
            <p>Title</p>
            <input type="text" name="title" maxlength="100" required value="<?= htmlspecialchars($_POST['title'] ?? '') ?>">
            <p>Date and time</p>
            <input type="datetime-local" name="event_date" required value="<?= htmlspecialchars($_POST['event_date'] ?? '') ?>">
            <p>Location</p>
            <input type="text" name="location" maxlength="100" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
            <p>Description</p>
            <textarea name="description" rows="4" maxlength="1000"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            <br><br>
            <button type="submit" class="Join">Create event</button>
        </form>
    </main>
<?php include 'includes/footer.php'; ?>