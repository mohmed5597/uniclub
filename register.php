<?php
require 'includes/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $pass     = $_POST['password'];

    if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $error = 'Username must be 3-30 characters: letters, numbers, underscore.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password needs at least 6 characters.';
    } else {
        $check = $pdo->prepare('SELECT username, email FROM users WHERE username = ? OR email = ?');
        $check->execute([$username, $email]);
        $existing = $check->fetch();

        if ($existing) {
            $error = ($existing['username'] === $username)
                ? 'This username is taken.'
                : 'This email is already registered.';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $insert = $pdo->prepare('INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)');
            $insert->execute([$username, $email, $hash]);

            session_regenerate_id(true);
            $_SESSION['user_id'] = $pdo->lastInsertId();
            $_SESSION['user_name'] = $username;
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle = 'Register';
include 'includes/header.php';
?>
    <main>
        <h2>Register</h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <p>Username</p>
            <input type="text" name="username" required value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            <p>Email</p>
            <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            <p>Password</p>
            <input type="password" name="password" required>
            <br><br>
            <button type="submit" class="Join">Create account</button>
        </form>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </main>
<?php include 'includes/footer.php'; ?>