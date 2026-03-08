<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

checkAdmin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$success = '';
$error = '';

if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM categories WHERE id = $id";
    if ($conn->query($query)) {
        $success = 'Category deleted successfully!';
        $action = 'list';
    } else {
        $error = 'Failed to delete category.';
    }
}

if ($action === 'add' || $action === 'edit') {
    $page_title = $action === 'add' ? 'Add Category' : 'Edit Category';
    
    $category = [
        'name' => '',
        'description' => ''
    ];
    
    if ($action === 'edit' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $category = getCategoryById($id);
        if (!$category) {
            redirect(ADMIN_URL . '/categories.php');
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = sanitize($_POST['name']);
        $description = sanitize($_POST['description']);
        $slug = createSlug($name);
        
        if (empty($name)) {
            $error = 'Category name is required.';
        } else {
            if ($action === 'add') {
                $query = "INSERT INTO categories (name, slug, description) VALUES ('$name', '$slug', '$description')";
                
                if ($conn->query($query)) {
                    $success = 'Category created successfully!';
                    redirect(ADMIN_URL . '/categories.php?success=' . urlencode($success));
                } else {
                    $error = 'Failed to create category.';
                }
            } else {
                $id = intval($_GET['id']);
                $query = "UPDATE categories SET name = '$name', slug = '$slug', description = '$description' WHERE id = $id";
                
                if ($conn->query($query)) {
                    $success = 'Category updated successfully!';
                    redirect(ADMIN_URL . '/categories.php?success=' . urlencode($success));
                } else {
                    $error = 'Failed to update category.';
                }
            }
        }
    }
    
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
            <div class="form-group">
                <label for="name">Category Name *</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($category['name']); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($category['description']); ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Create Category' : 'Update Category'; ?>
                </button>
                <a href="<?php echo ADMIN_URL; ?>/categories.php" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
    
    <?php
    require_once 'includes/footer.php';
    
} else {
    $page_title = 'Manage Categories';
    
    if (isset($_GET['success'])) {
        $success = $_GET['success'];
    }
    
    $categories = getCategories();
    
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
        <a href="<?php echo ADMIN_URL; ?>/categories.php?action=add" class="btn-primary">
            <i class="fas fa-plus"></i> Add New Category
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Slug</th>
                    <th>Description</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?php echo $cat['id']; ?></td>
                        <td><?php echo htmlspecialchars($cat['name']); ?></td>
                        <td><?php echo $cat['slug']; ?></td>
                        <td><?php echo truncate($cat['description'], 60); ?></td>
                        <td><?php echo timeAgo($cat['created_at']); ?></td>
                        <td class="table-actions">
                            <a href="<?php echo SITE_URL; ?>/category.php?slug=<?php echo $cat['slug']; ?>" target="_blank" class="btn-icon" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo ADMIN_URL; ?>/categories.php?action=edit&id=<?php echo $cat['id']; ?>" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="<?php echo ADMIN_URL; ?>/categories.php?action=delete&id=<?php echo $cat['id']; ?>" class="btn-icon btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this category?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No categories found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php
    require_once 'includes/footer.php';
}
?>
