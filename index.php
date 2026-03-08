<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

$page_title = 'Home';
$page_description = 'Latest news from Sri Lanka and around the world';

$featured_news = getFeaturedNews(4);
$latest_news = getLatestNews(12);
$categories = getCategories();

require_once 'includes/header.php';
?>

<section class="hero-section">
    <div class="container">
        <div class="hero-grid">
            <?php if (!empty($featured_news)): ?>
                <div class="hero-main">
                    <?php $main_news = $featured_news[0]; ?>
                    <a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $main_news['slug']; ?>" class="hero-card">
                        <img src="<?php echo $main_news['featured_image']; ?>" alt="<?php echo htmlspecialchars($main_news['title']); ?>">
                        <div class="hero-overlay">
                            <span class="category-badge"><?php echo $main_news['category_name']; ?></span>
                            <h2><?php echo htmlspecialchars($main_news['title']); ?></h2>
                            <p><?php echo truncate($main_news['excerpt'], 120); ?></p>
                            <div class="meta">
                                <span><i class="far fa-clock"></i> <?php echo timeAgo($main_news['published_at']); ?></span>
                                <span><i class="far fa-eye"></i> <?php echo $main_news['views']; ?> views</span>
                            </div>
                        </div>
                    </a>
                </div>
                
                <div class="hero-side">
                    <?php for ($i = 1; $i < 4 && $i < count($featured_news); $i++): 
                        $news = $featured_news[$i];
                    ?>
                    <a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $news['slug']; ?>" class="hero-side-card">
                        <img src="<?php echo $news['featured_image']; ?>" alt="<?php echo htmlspecialchars($news['title']); ?>">
                        <div class="hero-side-content">
                            <span class="category-badge"><?php echo $news['category_name']; ?></span>
                            <h3><?php echo htmlspecialchars($news['title']); ?></h3>
                            <span class="time"><i class="far fa-clock"></i> <?php echo timeAgo($news['published_at']); ?></span>
                        </div>
                    </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="latest-news-section">
    <div class="container">
        <div class="section-header">
            <h2>Latest News</h2>
            <div class="section-divider"></div>
        </div>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <div class="news-grid" style="grid-template-columns: repeat(2, 1fr);">
                <?php foreach (array_slice($latest_news, 0, 8) as $news): ?>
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
            
            <aside style="display: flex; flex-direction: column; gap: 25px;">
                <div class="trending-widget">
                    <h3>🔥 Trending Now</h3>
                    <?php 
                    $trending = array_slice($featured_news, 0, 5);
                    $counter = 1;
                    foreach ($trending as $trend): 
                    ?>
                    <a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $trend['slug']; ?>" class="trending-item">
                        <div class="trending-number"><?php echo $counter++; ?></div>
                        <h4><?php echo htmlspecialchars($trend['title']); ?></h4>
                    </a>
                    <?php endforeach; ?>
                </div>
                
                <div class="weather-widget">
                    <h3 style="margin: 0 0 10px 0;">🌤 Weather</h3>
                    <div class="weather-location">Colombo, Sri Lanka</div>
                    <div class="weather-icon">☀️</div>
                    <div class="weather-temp">29°C</div>
                    <div class="weather-details">
                        <div class="weather-detail-item">
                            <i class="fas fa-wind"></i>
                            <span>15 km/h</span>
                        </div>
                        <div class="weather-detail-item">
                            <i class="fas fa-tint"></i>
                            <span>65%</span>
                        </div>
                        <div class="weather-detail-item">
                            <i class="fas fa-eye"></i>
                            <span>10 km</span>
                        </div>
                    </div>
                </div>
                
                <div class="newsletter-widget">
                    <h3>📧 Newsletter</h3>
                    <p>Subscribe to get latest news delivered to your inbox</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email address" required>
                        <button type="submit">Subscribe</button>
                    </form>
                </div>
            </aside>
        </div>
    </div>
</section>

<section class="stats-banner">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <i class="fas fa-newspaper"></i>
                <span class="stat-number">27+</span>
                <span class="stat-label">News Articles</span>
            </div>
            <div class="stat-item">
                <i class="fas fa-users"></i>
                <span class="stat-number">10K+</span>
                <span class="stat-label">Daily Readers</span>
            </div>
            <div class="stat-item">
                <i class="fas fa-globe"></i>
                <span class="stat-number">8</span>
                <span class="stat-label">Categories</span>
            </div>
            <div class="stat-item">
                <i class="fas fa-award"></i>
                <span class="stat-number">100%</span>
                <span class="stat-label">Verified News</span>
            </div>
        </div>
    </div>
</section>

<section class="video-section">
    <div class="container">
        <h2>📹 Latest Videos</h2>
        <div class="video-grid">
            <div class="video-card">
                <div class="video-thumbnail">
                    <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=400" alt="Video">
                    <div class="video-play-btn"><i class="fas fa-play"></i></div>
                </div>
                <div class="video-info">
                    <h4>Parliament Session Highlights</h4>
                    <div class="video-meta">
                        <span><i class="far fa-clock"></i> 2 hours ago</span>
                        <span><i class="far fa-eye"></i> 1.2K views</span>
                    </div>
                </div>
            </div>
            <div class="video-card">
                <div class="video-thumbnail">
                    <img src="https://images.unsplash.com/photo-1531415074968-036ba1b575da?w=400" alt="Video">
                    <div class="video-play-btn"><i class="fas fa-play"></i></div>
                </div>
                <div class="video-info">
                    <h4>Cricket Match Highlights</h4>
                    <div class="video-meta">
                        <span><i class="far fa-clock"></i> 5 hours ago</span>
                        <span><i class="far fa-eye"></i> 3.5K views</span>
                    </div>
                </div>
            </div>
            <div class="video-card">
                <div class="video-thumbnail">
                    <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=400" alt="Video">
                    <div class="video-play-btn"><i class="fas fa-play"></i></div>
                </div>
                <div class="video-info">
                    <h4>Tech Hub Opening Ceremony</h4>
                    <div class="video-meta">
                        <span><i class="far fa-clock"></i> 1 day ago</span>
                        <span><i class="far fa-eye"></i> 890 views</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="categories-section">
    <div class="container">
        <div class="section-header">
            <h2>Browse by Category</h2>
            <div class="section-divider"></div>
        </div>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            <div class="categories-grid" style="grid-template-columns: repeat(2, 1fr);">
                <?php foreach ($categories as $category): ?>
                <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $category['slug']; ?>" class="category-card">
                    <i class="fas fa-newspaper"></i>
                    <h3><?php echo $category['name']; ?></h3>
                    <p><?php echo truncate($category['description'], 60); ?></p>
                </a>
                <?php endforeach; ?>
            </div>
            
            <aside style="display: flex; flex-direction: column; gap: 25px;">
                <div class="popular-tags">
                    <h3>🏷 Popular Tags</h3>
                    <div class="tags-cloud">
                        <a href="#" class="tag-item">Politics</a>
                        <a href="#" class="tag-item">Cricket</a>
                        <a href="#" class="tag-item">Technology</a>
                        <a href="#" class="tag-item">Business</a>
                        <a href="#" class="tag-item">Health</a>
                        <a href="#" class="tag-item">Education</a>
                        <a href="#" class="tag-item">Entertainment</a>
                        <a href="#" class="tag-item">Sports</a>
                        <a href="#" class="tag-item">International</a>
                        <a href="#" class="tag-item">Economy</a>
                        <a href="#" class="tag-item">Development</a>
                        <a href="#" class="tag-item">Tourism</a>
                    </div>
                </div>
                
                <div class="poll-widget">
                    <h3>📊 Quick Poll</h3>
                    <div class="poll-question">What news category interests you most?</div>
                    <form class="poll-options">
                        <label class="poll-option">
                            <input type="radio" name="poll" value="politics">
                            <span>Politics</span>
                        </label>
                        <label class="poll-option">
                            <input type="radio" name="poll" value="sports">
                            <span>Sports</span>
                        </label>
                        <label class="poll-option">
                            <input type="radio" name="poll" value="technology">
                            <span>Technology</span>
                        </label>
                        <label class="poll-option">
                            <input type="radio" name="poll" value="business">
                            <span>Business</span>
                        </label>
                        <button type="submit" class="poll-button">Vote Now</button>
                    </form>
                </div>
                
                <div class="social-feed-widget">
                    <h3>📱 Social Updates</h3>
                    <div class="social-feed-item">
                        <div class="social-feed-icon twitter">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <div class="social-feed-content">
                            <p>Breaking: Parliament debates new education reforms</p>
                            <span class="social-feed-time">2 hours ago</span>
                        </div>
                    </div>
                    <div class="social-feed-item">
                        <div class="social-feed-icon facebook">
                            <i class="fab fa-facebook"></i>
                        </div>
                        <div class="social-feed-content">
                            <p>Cricket team celebrates historic victory parade</p>
                            <span class="social-feed-time">5 hours ago</span>
                        </div>
                    </div>
                    <div class="social-feed-item">
                        <div class="social-feed-icon twitter">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <div class="social-feed-content">
                            <p>Tech startup secures major international funding</p>
                            <span class="social-feed-time">1 day ago</span>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
