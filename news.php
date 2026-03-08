<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

if (!isset($_GET['slug'])) {
    redirect(SITE_URL);
}

$slug = sanitize($_GET['slug']);
$news = getNewsBySlug($slug);

if (!$news) {
    redirect(SITE_URL);
}

incrementViews($news['id']);

$page_title = $news['title'];
$page_description = $news['excerpt'];

$related_news = getNewsByCategory($news['category_id'], 4);

require_once 'includes/header.php';
?>

<section class="news-detail-section">
    <div class="container">
        <div class="news-detail-wrapper">
            <article class="news-detail">
                <div class="news-header">
                    <span class="category-badge"><?php echo $news['category_name']; ?></span>
                    <h1><?php echo htmlspecialchars($news['title']); ?></h1>
                    <div class="news-meta-detail">
                        <span><i class="far fa-user"></i> By <?php echo $news['author_name']; ?></span>
                        <span><i class="far fa-calendar"></i> <?php echo formatDate($news['published_at']); ?></span>
                        <span><i class="far fa-eye"></i> <?php echo $news['views']; ?> views</span>
                    </div>
                </div>
                
                <div class="news-image-detail">
                    <img src="<?php echo $news['featured_image']; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                </div>
                
                <div class="news-content-detail">
                    <?php echo nl2br(htmlspecialchars($news['content'])); ?>
                </div>
                
                <div class="share-section">
                    <h3>Share this article</h3>
                    <div class="share-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/news.php?slug=' . $news['slug']); ?>" target="_blank" class="share-btn facebook">
                            <i class="fab fa-facebook"></i> Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/news.php?slug=' . $news['slug']); ?>&text=<?php echo urlencode($news['title']); ?>" target="_blank" class="share-btn twitter">
                            <i class="fab fa-twitter"></i> Twitter
                        </a>
                        <a href="https://wa.me/?text=<?php echo urlencode($news['title'] . ' - ' . SITE_URL . '/news.php?slug=' . $news['slug']); ?>" target="_blank" class="share-btn whatsapp">
                            <i class="fab fa-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                </div>
            </article>
            
            <aside class="news-sidebar">
                <div class="sidebar-widget">
                    <h3>Related News</h3>
                    <div class="related-news-list">
                        <?php foreach ($related_news as $related): 
                            if ($related['id'] != $news['id']):
                        ?>
                        <a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $related['slug']; ?>" class="related-news-item">
                            <img src="<?php echo $related['featured_image']; ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                            <div class="related-news-content">
                                <h4><?php echo htmlspecialchars($related['title']); ?></h4>
                                <span class="time"><?php echo timeAgo($related['published_at']); ?></span>
                            </div>
                        </a>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
                
                <div class="sidebar-widget">
                    <h3>Categories</h3>
                    <div class="category-list">
                        <?php 
                        $categories = getCategories();
                        foreach ($categories as $cat): 
                        ?>
                        <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $cat['slug']; ?>" class="category-item">
                            <?php echo $cat['name']; ?>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
