<?php
require 'includes/db.php';

$events = $pdo->query(
    'SELECT e.title, e.description, e.event_date, e.location,
            c.id AS club_id, c.name AS club_name
     FROM events e
     JOIN clubs c ON c.id = e.club_id
     WHERE e.event_date >= NOW()
     ORDER BY e.event_date ASC'
)->fetchAll();

$pageTitle = 'Events';
include 'includes/header.php';
?>
    <main>
        <h2>Upcoming Events</h2>

        <?php if (!$events): ?>
            <p>No upcoming events yet. Join a club and add one!</p>
        <?php endif; ?>

        <?php foreach ($events as $ev): ?>
            <div class="post">
                <h3><?= htmlspecialchars($ev['title']) ?></h3>
                <p>
                    <a href="club.php?id=<?= (int)$ev['club_id'] ?>"><?= htmlspecialchars($ev['club_name']) ?></a>
                    &middot; <?= date('D, d M Y H:i', strtotime($ev['event_date'])) ?>
                    <?php if ($ev['location']): ?>&middot; <?= htmlspecialchars($ev['location']) ?><?php endif; ?>
                </p>
                <p><?= nl2br(htmlspecialchars($ev['description'] ?? '')) ?></p>
            </div>
        <?php endforeach; ?>
    </main>
<?php include 'includes/footer.php'; ?>