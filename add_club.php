<?php
require 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $file = $_FILES['image'] ?? null;

    if (mb_strlen($name) < 3 || mb_strlen($name) > 50) {
        $error = 'Club name must be 3-50 characters.';
    } elseif (mb_strlen($description) > 1000) {
        $error = 'Description is too long (max 1000 characters).';
    } elseif (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please choose a picture (max 2 MB).';
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $error = 'Picture is too big (max 2 MB).';
    } else {
        $info = getimagesize($file['tmp_name']);
        $allowed = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG  => 'png',
            IMAGETYPE_WEBP => 'webp',
        ];

        if ($info === false || !isset($allowed[$info[2]])) {
            $error = 'File must be a JPG, PNG or WEBP image.';
        } else {
            $newName = 'club_' . bin2hex(random_bytes(8)) . '.' . $allowed[$info[2]];

            if (!move_uploaded_file($file['tmp_name'], __DIR__ . '/imgs/' . $newName)) {
                $error = 'Could not save the picture.';
            } else {
                $ins = $pdo->prepare('INSERT INTO clubs (name, img, description, created_by) VALUES (?, ?, ?, ?)');
                $ins->execute([$name, $newName, $description, $_SESSION['user_id']]);
                $clubId = $pdo->lastInsertId();

                $pdo->prepare('INSERT INTO memberships (user_id, club_id) VALUES (?, ?)')
                    ->execute([$_SESSION['user_id'], $clubId]);

                header('Location: club.php?id=' . $clubId);
                exit;
            }
        }
    }
}

$pageTitle = 'Add Club';
include 'includes/header.php';
?>
    <main>
        <h2>Add a Club</h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <p>Club name</p>
            <input type="text" name="name" maxlength="50" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            <p>Description</p>
            <textarea name="description" rows="4" maxlength="1000"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
            <p>Picture (JPG, PNG or WEBP, max 2 MB)</p>
            <input type="file" name="image" accept="image/png,image/jpeg,image/webp" required>
            <br><br>
            <button type="submit" class="Join">Create club</button>
        </form>
    </main>
<?php include 'includes/footer.php'; ?>