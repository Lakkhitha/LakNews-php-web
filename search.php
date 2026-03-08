<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$search_query = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$results = [];

if (!empty($search_query)) {
    $results = searchNews($search_query, 20);
}

$page_title = 'Search Results';
$page_description = 'Search results for ' . htmlspecialchars($search_query);

require_once 'includes/header.php';
?>

<section class="search-section">
    <div class="container">
        <div class="search-header">
            <h1>Search Results</h1>
            <?php if (!empty($search_query)): ?>
            <p>Showing results for: <strong>"<?php echo htmlspecialchars($search_query); ?>"</strong></p>
            <p class="results-count"><?php echo count($results); ?> articles found</p>
            <?php endif; ?>
        </div>
        
        <div class="search-form-large">
            <form action="<?php echo SITE_URL; ?>/search.php" method="GET">
                <input type="text" name="q" placeholder="Search news..." value="<?php echo htmlspecialchars($search_query); ?>" required>
                <button type="submit"><i class="fas fa-search"></i> Search</button>
            </form>
        </div>
        
        <?php if (!empty($search_query)): ?>
            <?php if (!empty($results)): ?>
            <div class="news-grid">
                <?php foreach ($results as $news): ?>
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
            <div class="no-results">
                <i class="fas fa-search"></i>
                <h2>No results found</h2>
                <p>We couldn't find any articles matching your search. Try different keywords or browse our categories.</p>
                <a href="<?php echo SITE_URL; ?>" class="btn-primary">Back to Home</a>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
