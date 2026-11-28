<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Uniclub') ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&icon_names=menu" />
    <link rel="icon" type="images/x-icon" href="imgs/icon.ico">
</head>
<body data-logged-in="<?= isset($_SESSION['user_id']) ? '1' : '0' ?>">
    <header>
        <h1 class="title">Uniclub</h1>
    </header>
    <nav class="navbar">
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="events.php">Events</a></li>
            <li><div class="dropdown">
                <button><span class="material-symbols-outlined">menu</span></button>
                <div class="dropdown-content">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="#">Hi, <?= htmlspecialchars($_SESSION['user_name']) ?></a>
                    <a href="add_club.php">Add Club</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                    
                <?php endif; ?>
                </div>
            </div></li>
        </ul>
    </nav>
    <br>