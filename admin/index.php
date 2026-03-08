<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

checkAdmin();

$page_title = 'Dashboard';

$total_news = getTotalNews();
$total_categories = getTotalCategories();
$total_users = getTotalUsers();
$total_comments = getTotalComments();

$query = "SELECT COUNT(*) as total FROM contact_messages WHERE status = 'unread'";
$result = $conn->query($query);
$unread_messages = $result->fetch_assoc()['total'];

$recent_news = getLatestNews(10);

require_once 'includes/header.php';
?>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-newspaper"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_news; ?></h3>
            <p>Total News Articles</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-folder"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_categories; ?></h3>
            <p>Categories</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $total_users; ?></h3>
            <p>Total Users</p>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-icon">
            <i class="fas fa-envelope"></i>
        </div>
        <div class="stat-info">
            <h3><?php echo $unread_messages; ?></h3>
            <p>Unread Messages</p>
        </div>
    </div>
</div>

<div class="dashboard-actions">
    <a href="<?php echo ADMIN_URL; ?>/news.php?action=add" class="action-btn">
        <i class="fas fa-plus"></i> Add New Article
    </a>
    <a href="<?php echo ADMIN_URL; ?>/categories.php?action=add" class="action-btn">
        <i class="fas fa-folder-plus"></i> Add Category
    </a>
    <a href="<?php echo ADMIN_URL; ?>/messages.php" class="action-btn">
        <i class="fas fa-envelope"></i> View Messages
    </a>
    <a href="<?php echo SITE_URL; ?>" target="_blank" class="action-btn">
        <i class="fas fa-globe"></i> View Website
    </a>
</div>

<div class="dashboard-section">
    <h2>Recent News Articles</h2>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Author</th>
                    <th>Views</th>
                    <th>Status</th>
                    <th>Published</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($recent_news)): ?>
                    <?php foreach ($recent_news as $news): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($news['title']); ?></td>
                        <td><?php echo $news['category_name']; ?></td>
                        <td><?php echo $news['author_name']; ?></td>
                        <td><?php echo $news['views']; ?></td>
                        <td><span class="badge badge-<?php echo $news['status']; ?>"><?php echo ucfirst($news['status']); ?></span></td>
                        <td><?php echo timeAgo($news['published_at']); ?></td>
                        <td class="table-actions">
                            <a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $news['slug']; ?>" target="_blank" class="btn-icon" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo ADMIN_URL; ?>/news.php?action=edit&id=<?php echo $news['id']; ?>" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No news articles found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
