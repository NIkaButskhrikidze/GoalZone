<?php
include 'includes/db.php';
include 'includes/header.php';

$allowed = ['Premier League', 'La Liga', 'Champions League', 'Serie A', 'Bundesliga', 'World Cup'];
$league  = (isset($_GET['name']) && in_array($_GET['name'], $allowed))
           ? $_GET['name'] : 'Premier League';
$sort    = (isset($_GET['sort']) && $_GET['sort'] === 'popular') ? 'popular' : 'latest';
$order   = $sort === 'popular' ? 'views DESC' : 'created_at DESC';

$stmt = $pdo->prepare("SELECT * FROM posts WHERE category = ? ORDER BY $order");
$stmt->execute([$league]);
$posts = $stmt->fetchAll();

$league_icons = [
    'Premier League'   => 'fa-shield-halved',
    'La Liga'          => 'fa-star',
    'Champions League' => 'fa-trophy',
    'Serie A'          => 'fa-futbol',
    'Bundesliga'       => 'fa-circle',
    'World Cup'        => 'fa-earth-americas',
];
$league_names_ka = [
    'Premier League'   => 'პრემიერ ლიგა',
    'La Liga'          => 'ლა ლიგა',
    'Champions League' => 'ჩემპიონთა ლიგა',
    'Serie A'          => 'სერია A',
    'Bundesliga'       => 'ბუნდესლიგა',
    'World Cup'        => 'მსოფლიო ჩემპიონატი',
];
$icon = $league_icons[$league] ?? 'fa-futbol';
$league_ka = $league_names_ka[$league] ?? $league;
?>

<div class="league-header-box">
    <h2><i class="fa-solid <?= $icon ?>" style="color:var(--green);margin-right:10px;"></i>
        <?= htmlspecialchars($league_ka) ?>
    </h2>
    <div class="sort-box">
        <span>სორტირება:</span>
        <a href="league.php?name=<?= urlencode($league) ?>&sort=latest"
           class="<?= $sort === 'latest' ? 'active' : '' ?>">
           <i class="fa-solid fa-clock"></i> ახალი
        </a>
        <a href="league.php?name=<?= urlencode($league) ?>&sort=popular"
           class="<?= $sort === 'popular' ? 'active' : '' ?>">
           <i class="fa-solid fa-fire"></i> პოპულარული
        </a>
    </div>
</div>

<div class="side-ad-layout">
    <div class="ad-side ad-side-left">
        <div class="ad-banner side-ad">
            <small>რეკლამა</small>
            <p>Side Banner (160×600)</p>
        </div>
    </div>

<main class="main-layout">
    <section class="content-area">
        <div class="posts-grid">
            <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $post): ?>
                <article class="post-card">
                    <div class="card-img">
                        <img src="/football-blog/uploads/<?= htmlspecialchars($post['image']) ?>"
                             alt="<?= htmlspecialchars($post['title']) ?>" loading="lazy">
                        <span class="card-badge"><?= htmlspecialchars($post['category']) ?></span>
                    </div>
                    <div class="card-body">
                        <h3><?= htmlspecialchars($post['title']) ?></h3>
                        <p><?= htmlspecialchars(mb_strimwidth(strip_tags($post['description']), 0, 115, '…')) ?></p>
                        <div class="card-footer">
                            <span><i class="fa-regular fa-eye"></i> <?= number_format($post['views']) ?></span>
                            <a href="post.php?id=<?= $post['id'] ?>" class="btn-read">სრულად</a>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fa-solid fa-futbol"></i>
                    <p>ამ ლიგაში სტატიები ჯერ არ არის.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <aside class="sidebar">
        <div class="sidebar-widget">
            <h3>ლიგები</h3>
            <ul class="league-list">
                <?php foreach ($allowed as $lg): ?>
                <li>
                    <a href="league.php?name=<?= urlencode($lg) ?>"
                       <?= $lg === $league ? 'style="color:var(--green);"' : '' ?>>
                        <i class="fa-solid fa-circle-chevron-right"></i> <?= $league_names_ka[$lg] ?? $lg ?>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </aside>
</main>

</div><!-- /.side-ad-layout -->

<?php include 'includes/footer.php'; ?>
