<?php
include 'includes/db.php';
include 'includes/header.php';

// Pagination
$limit = 7;
$page  = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$start = ($page - 1) * $limit;

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if (!empty($search)) {
    $s = '%' . $search . '%';
    $stmt = $pdo->prepare(
        "SELECT * FROM posts
         WHERE title LIKE :s1 OR description LIKE :s2
         ORDER BY created_at DESC LIMIT :start, :lim"
    );
    $stmt->bindValue(':s1', $s, PDO::PARAM_STR);
    $stmt->bindValue(':s2', $s, PDO::PARAM_STR);
    $count_sql = "SELECT COUNT(*) FROM posts WHERE title LIKE ? OR description LIKE ?";
    $total_stmt = $pdo->prepare($count_sql);
    $total_stmt->execute([$s, $s]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM posts ORDER BY created_at DESC LIMIT :start, :lim");
    $total_stmt = $pdo->query("SELECT COUNT(*) FROM posts");
}
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':lim',   $limit, PDO::PARAM_INT);
$stmt->execute();
$posts       = $stmt->fetchAll();
$total_posts = $total_stmt->fetchColumn();
$pages       = (int) ceil($total_posts / $limit);

// Hero post (latest with image)
$hero = null;
if (empty($search) && $page === 1 && !empty($posts)) {
    $hero = $posts[0];
    $posts = array_slice($posts, 1);
}

// Sidebar: popular posts
$popular_stmt = $pdo->query("SELECT id, title, image, views FROM posts ORDER BY views DESC LIMIT 2");
$popular = $popular_stmt->fetchAll();
?>

<!-- Top ad banner -->
<div class="ad-banner top-ad">
    <small>რეკლამა</small>
    <p>სარეკლამო ბანერი (Top Banner 970×90)</p>
</div>

<!-- Hero post -->
<?php if ($hero && !(isset($_SESSION['user_logged']) && $_SESSION['user_role'] === 'admin')): ?>
<a href="post.php?id=<?= $hero['id'] ?>" class="hero-post" style="display:flex;">
    <img src="/football-blog/uploads/<?= htmlspecialchars($hero['image']) ?>"
         alt="<?= htmlspecialchars($hero['title']) ?>" loading="lazy">
    <div class="hero-overlay"></div>
    <div class="hero-body">
        <span class="card-badge"><?= htmlspecialchars($hero['category']) ?></span>
        <h2><?= htmlspecialchars($hero['title']) ?></h2>
        <div class="hero-meta">
            <span><i class="fa-regular fa-calendar"></i> <?= date('d M Y', strtotime($hero['created_at'])) ?></span>
            <span><i class="fa-regular fa-eye"></i> <?= number_format($hero['views']) ?></span>
        </div>
        <span class="btn-read">სრულად წაკითხვა</span>
    </div>
</a>
<?php endif; ?>

<div class="side-ad-layout">
    <!-- Left Ad -->
    <div class="ad-side ad-side-left">
        <div class="ad-banner side-ad">
            <small>რეკლამა</small>
            <p>Side Banner (160×600)</p>
        </div>
    </div>

<main class="main-layout">
    <!-- Posts -->
    <section class="content-area">
        <h2 class="section-title">
            <?= !empty($search)
                ? 'ძებნის შედეგები: "' . htmlspecialchars($search) . '"'
                : 'უახლესი სიახლეები' ?>
        </h2>

        <div class="posts-grid">
            <?php if (count($posts) > 0): ?>
                <?php foreach ($posts as $index => $post): ?>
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
                                <span>
                                    <i class="fa-regular fa-calendar"></i>
                                    <?= date('d M Y', strtotime($post['created_at'])) ?>
                                    &nbsp;&nbsp;<i class="fa-regular fa-eye"></i>
                                    <?= number_format($post['views']) ?>
                                </span>
                                <a href="post.php?id=<?= $post['id'] ?>" class="btn-read">სრულად</a>
                            </div>
                        </div>
                    </article>

                    <?php if ($index === 2): ?>
                    <div class="ad-banner mid-posts-ad" style="grid-column:1/-1;">
                        <small>რეკლამა</small>
                        <p>In-Feed Banner (600×100)</p>
                    </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <p>პოსტები ვერ მოიძებნა.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Pagination -->
        <?php if ($pages > 1): ?>
        <nav class="pagination" aria-label="გვერდები">
            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>" aria-label="წინა">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $pages; $i++): ?>
                <a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>"
                   class="<?= $page === $i ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
            <?php if ($page < $pages): ?>
                <a href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>" aria-label="შემდეგი">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </nav>
        <?php endif; ?>
    </section>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="ad-banner sidebar-ad">
            <small>რეკლამა</small>
            <p>Sidebar Banner (300×250)</p>
        </div>

        <div class="sidebar-widget">
            <h3>ლიგები</h3>
            <ul class="league-list">
                <li><a href="league.php?name=Premier League"><i class="fa-solid fa-circle-chevron-right"></i> პრემიერ ლიგა</a></li>
                <li><a href="league.php?name=La Liga"><i class="fa-solid fa-circle-chevron-right"></i> ლა ლიგა</a></li>
                <li><a href="league.php?name=Champions League"><i class="fa-solid fa-circle-chevron-right"></i> ლიგა ჩემპიონთა</a></li>
                <li><a href="league.php?name=Serie A"><i class="fa-solid fa-circle-chevron-right"></i> სერია A</a></li>
                <li><a href="league.php?name=Bundesliga"><i class="fa-solid fa-circle-chevron-right"></i> ბუნდესლიგა</a></li>
                <li><a href="league.php?name=World Cup"><i class="fa-solid fa-circle-chevron-right"></i> მსოფლიო ჩემპიონატი</a></li>
            </ul>
        </div>

        <?php if (!empty($popular)): ?>
        <div class="sidebar-widget">
            <h3>🔥 პოპულარული</h3>
            <?php foreach ($popular as $idx => $p): ?>
            <div class="popular-post-item">
                <img src="/football-blog/uploads/<?= htmlspecialchars($p['image']) ?>"
                     alt="<?= htmlspecialchars($p['title']) ?>" loading="lazy">
                <span class="pop-rank"><?= $idx + 1 ?></span>
                <div class="pop-info">
                    <h4><a href="post.php?id=<?= $p['id'] ?>"><?= htmlspecialchars(mb_strimwidth($p['title'], 0, 55, '…')) ?></a></h4>
                    <span><i class="fa-regular fa-eye"></i> <?= number_format($p['views']) ?> ნახვა</span>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </aside>
</main>

</div><!-- /.side-ad-layout -->

<?php include 'includes/footer.php'; ?>
