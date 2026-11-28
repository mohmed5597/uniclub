<?php
require 'includes/db.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $pass     = $_POST['password'];

    $stmt = $pdo->prepare('SELECT id, username, password_hash FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['username'];
        header('Location: index.php');
        exit;
    }
    $error = 'Wrong username or password.';
}

$pageTitle = 'Login';
include 'includes/header.php';
?>
    <main>
        <h2>Login</h2>

        <?php if ($error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post">
            <p>Username</p>
            <input type="text" name="username" required>
            <p>Password</p>
            <input type="password" name="password" required>
            <br><br>
            <button type="submit" class="Join">Login</button>
        </form>
        <p>No account? <a href="register.php">Register</a></p>
    </main>
<?php include 'includes/footer.php'; ?>