<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

if (!isset($_GET['slug'])) {
    redirect(SITE_URL);
}

$slug = sanitize($_GET['slug']);
$category = null;
$categories = getCategories();

foreach ($categories as $cat) {
    if ($cat['slug'] === $slug) {
        $category = $cat;
        break;
    }
}

if (!$category) {
    redirect(SITE_URL);
}

$news_list = getNewsByCategory($category['id'], 20);

$page_title = $category['name'];
$page_description = $category['description'];

require_once 'includes/header.php';
?>

<section class="category-section">
    <div class="container">
        <div class="category-header">
            <h1><?php echo htmlspecialchars($category['name']); ?></h1>
            <p><?php echo htmlspecialchars($category['description']); ?></p>
        </div>
        
        <?php if (!empty($news_list)): ?>
        <div class="news-grid">
            <?php foreach ($news_list as $news): ?>
            <article class="news-card">
                <a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $news['slug']; ?>" class="news-image">
                    <img src="<?php echo $news['featured_image']; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                    <span class="category-badge"><?php echo $news['category_name']; ?></span>
                </a>
                <div class="news-content">
                    <h3><a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $news['slug']; ?>"><?php echo htmlspecialchars($news['title']); ?></a></h3>
                    <p><?php echo truncate($news['excerpt'], 100); ?></p>
                    <div class="news-meta">
                        <span><i class="far fa-user"></i> <?php echo $news['author_name']; ?></span>
                        <span><i class="far fa-clock"></i> <?php echo timeAgo($news['published_at']); ?></span>
                        <span><i class="far fa-eye"></i> <?php echo $news['views']; ?></span>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <div class="no-news">
            <i class="fas fa-newspaper"></i>
            <p>No news articles found in this category yet.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
