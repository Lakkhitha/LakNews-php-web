<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

checkAdmin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$success = '';
$error = '';

if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM news WHERE id = $id";
    if ($conn->query($query)) {
        $success = 'News article deleted successfully!';
        $action = 'list';
    } else {
        $error = 'Failed to delete news article.';
    }
}

if ($action === 'add' || $action === 'edit') {
    $page_title = $action === 'add' ? 'Add News Article' : 'Edit News Article';
    
    $news = [
        'title' => '',
        'content' => '',
        'excerpt' => '',
        'featured_image' => '',
        'category_id' => '',
        'status' => 'draft'
    ];
    
    if ($action === 'edit' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $news = getNewsById($id);
        if (!$news) {
            redirect(ADMIN_URL . '/news.php');
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $title = sanitize($_POST['title']);
        $content = sanitize($_POST['content']);
        $excerpt = sanitize($_POST['excerpt']);
        $featured_image = sanitize($_POST['featured_image']);
        $category_id = intval($_POST['category_id']);
        $status = sanitize($_POST['status']);
        $slug = createSlug($title);
        
        if (empty($title) || empty($content)) {
            $error = 'Title and content are required.';
        } else {
            if ($action === 'add') {
                $author_id = $_SESSION['user_id'];
                $published_at = $status === 'published' ? date('Y-m-d H:i:s') : 'NULL';
                
                $query = "INSERT INTO news (title, slug, content, excerpt, featured_image, category_id, author_id, status, published_at) 
                          VALUES ('$title', '$slug', '$content', '$excerpt', '$featured_image', $category_id, $author_id, '$status', " . 
                          ($status === 'published' ? "'$published_at'" : "NULL") . ")";
                
                if ($conn->query($query)) {
                    $success = 'News article created successfully!';
                    redirect(ADMIN_URL . '/news.php?success=' . urlencode($success));
                } else {
                    $error = 'Failed to create news article.';
                }
            } else {
                $id = intval($_GET['id']);
                $published_at = $status === 'published' && empty($news['published_at']) ? date('Y-m-d H:i:s') : $news['published_at'];
                
                $query = "UPDATE news SET title = '$title', slug = '$slug', content = '$content', 
                          excerpt = '$excerpt', featured_image = '$featured_image', category_id = $category_id, 
                          status = '$status'";
                
                if ($status === 'published' && empty($news['published_at'])) {
                    $query .= ", published_at = '$published_at'";
                }
                
                $query .= " WHERE id = $id";
                
                if ($conn->query($query)) {
                    $success = 'News article updated successfully!';
                    redirect(ADMIN_URL . '/news.php?success=' . urlencode($success));
                } else {
                    $error = 'Failed to update news article.';
                }
            }
        }
    }
    
    $categories = getCategories();
    
    require_once 'includes/header.php';
    ?>
    
    <?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <div class="form-container">
        <form method="POST" class="admin-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $news['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo $cat['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="excerpt">Excerpt</label>
                <textarea id="excerpt" name="excerpt" rows="3"><?php echo htmlspecialchars($news['excerpt']); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="content">Content *</label>
                <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($news['content']); ?></textarea>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="featured_image">Featured Image URL</label>
                    <input type="url" id="featured_image" name="featured_image" value="<?php echo htmlspecialchars($news['featured_image']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="status">Status *</label>
                    <select id="status" name="status" required>
                        <option value="draft" <?php echo $news['status'] === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo $news['status'] === 'published' ? 'selected' : ''; ?>>Published</option>
                        <option value="archived" <?php echo $news['status'] === 'archived' ? 'selected' : ''; ?>>Archived</option>
                    </select>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Create Article' : 'Update Article'; ?>
                </button>
                <a href="<?php echo ADMIN_URL; ?>/news.php" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
    
    <?php
    require_once 'includes/footer.php';
    
} else {
    $page_title = 'Manage News Articles';
    
    if (isset($_GET['success'])) {
        $success = $_GET['success'];
    }
    
    $query = "SELECT n.*, c.name as category_name, u.full_name as author_name 
              FROM news n 
              LEFT JOIN categories c ON n.category_id = c.id 
              LEFT JOIN users u ON n.author_id = u.id 
              ORDER BY n.created_at DESC";
    $result = $conn->query($query);
    $news_list = $result->fetch_all(MYSQLI_ASSOC);
    
    require_once 'includes/header.php';
    ?>
    
    <?php if ($success): ?>
    <div class="alert alert-success">
        <i class="fas fa-check-circle"></i>
        <?php echo $success; ?>
    </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i>
        <?php echo $error; ?>
    </div>
    <?php endif; ?>
    
    <div class="page-actions">
        <a href="<?php echo ADMIN_URL; ?>/news.php?action=add" class="btn-primary">
            <i class="fas fa-plus"></i> Add New Article
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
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
                <?php if (!empty($news_list)): ?>
                    <?php foreach ($news_list as $news): ?>
                    <tr>
                        <td><?php echo $news['id']; ?></td>
                        <td><?php echo truncate($news['title'], 50); ?></td>
                        <td><?php echo $news['category_name']; ?></td>
                        <td><?php echo $news['author_name']; ?></td>
                        <td><?php echo $news['views']; ?></td>
                        <td><span class="badge badge-<?php echo $news['status']; ?>"><?php echo ucfirst($news['status']); ?></span></td>
                        <td><?php echo $news['published_at'] ? timeAgo($news['published_at']) : 'Not published'; ?></td>
                        <td class="table-actions">
                            <a href="<?php echo SITE_URL; ?>/news.php?slug=<?php echo $news['slug']; ?>" target="_blank" class="btn-icon" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo ADMIN_URL; ?>/news.php?action=edit&id=<?php echo $news['id']; ?>" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?php echo ADMIN_URL; ?>/news.php?action=delete&id=<?php echo $news['id']; ?>" class="btn-icon btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this article?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No news articles found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php
    require_once 'includes/footer.php';
}
?>
