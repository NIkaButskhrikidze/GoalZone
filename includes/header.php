<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoalZone | საფეხბურთო სიახლეები</title>
    <link rel="stylesheet" href="/football-blog/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<header class="main-header">
    <div class="container header-container">
        <a href="/football-blog/index.php" class="logo">
            <i class="fa-solid fa-futbol"></i> Goal<span>Zone</span>
        </a>

        <nav class="navbar" aria-label="მთავარი ნავიგაცია">
            <a href="/football-blog/index.php">მთავარი</a>
            <a href="/football-blog/league.php?name=World Cup">მსოფლიო ჩემპიონატი</a>
            <a href="/football-blog/league.php?name=Premier League">პრემიერ ლიგა</a>
            <a href="/football-blog/league.php?name=La Liga">ლა ლიგა</a>
            <a href="/football-blog/league.php?name=Champions League">ჩემპიონთა ლიგა</a>
            <a href="/football-blog/league.php?name=Serie A">სერია A</a>
            <a href="/football-blog/league.php?name=Bundesliga">ბუნდესლიგა</a>
            

            <?php if (isset($_SESSION['user_logged']) && $_SESSION['user_role'] === 'admin'): ?>
                <a href="/football-blog/admin/dashboard.php" class="admin-link">
                    <i class="fa-solid fa-gauge"></i> Dashboard
                </a>
            <?php endif; ?>

            <?php if (isset($_SESSION['user_logged'])): ?>
                <a href="/football-blog/admin/logout.php" class="logout-link">
                    <i class="fa-solid fa-sign-out"></i> გასვლა
                </a>
            <?php else: ?>
                <a href="/football-blog/admin/login.php">
                    <i class="fa-solid fa-user"></i> შესვლა
                </a>
            <?php endif; ?>
        </nav>

        <div class="search-box">
            <form action="/football-blog/index.php" method="GET" role="search">
                <input type="text" name="search"
                       placeholder="ძებნა..."
                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                       aria-label="სიახლეების ძებნა">
                <button type="submit" aria-label="ძებნა">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </button>
            </form>
        </div>

        <button class="menu-toggle" id="mobile-menu" aria-label="მენიუ" aria-expanded="false">
            <span class="bar"></span>
            <span class="bar"></span>
            <span class="bar"></span>
        </button>
    </div>
</header>

<div class="wrapper">
<div class="container">
