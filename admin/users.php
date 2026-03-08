<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

checkAdmin();

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$success = '';
$error = '';

if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($id === $_SESSION['user_id']) {
        $error = 'You cannot delete your own account.';
        $action = 'list';
    } else {
        $query = "DELETE FROM users WHERE id = $id";
        if ($conn->query($query)) {
            $success = 'User deleted successfully!';
            $action = 'list';
        } else {
            $error = 'Failed to delete user.';
        }
    }
}

if ($action === 'add' || $action === 'edit') {
    $page_title = $action === 'add' ? 'Add User' : 'Edit User';
    
    $user = [
        'username' => '',
        'email' => '',
        'full_name' => '',
        'role' => 'author'
    ];
    
    if ($action === 'edit' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $query = "SELECT * FROM users WHERE id = $id";
        $result = $conn->query($query);
        $user = $result->fetch_assoc();
        if (!$user) {
            redirect(ADMIN_URL . '/users.php');
        }
    }
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = sanitize($_POST['username']);
        $email = sanitize($_POST['email']);
        $full_name = sanitize($_POST['full_name']);
        $role = sanitize($_POST['role']);
        $password = $_POST['password'];
        
        if (empty($username) || empty($email) || empty($full_name)) {
            $error = 'Username, email, and full name are required.';
        } elseif ($action === 'add' && empty($password)) {
            $error = 'Password is required for new users.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            if ($action === 'add') {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $query = "INSERT INTO users (username, password, email, full_name, role) 
                          VALUES ('$username', '$hashed_password', '$email', '$full_name', '$role')";
                
                if ($conn->query($query)) {
                    $success = 'User created successfully!';
                    redirect(ADMIN_URL . '/users.php?success=' . urlencode($success));
                } else {
                    $error = 'Failed to create user. Username or email may already exist.';
                }
            } else {
                $id = intval($_GET['id']);
                $query = "UPDATE users SET username = '$username', email = '$email', 
                          full_name = '$full_name', role = '$role'";
                
                if (!empty($password)) {
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    $query .= ", password = '$hashed_password'";
                }
                
                $query .= " WHERE id = $id";
                
                if ($conn->query($query)) {
                    $success = 'User updated successfully!';
                    redirect(ADMIN_URL . '/users.php?success=' . urlencode($success));
                } else {
                    $error = 'Failed to update user.';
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
            <div class="form-row">
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="role">Role *</label>
                    <select id="role" name="role" required>
                        <option value="author" <?php echo $user['role'] === 'author' ? 'selected' : ''; ?>>Author</option>
                        <option value="editor" <?php echo $user['role'] === 'editor' ? 'selected' : ''; ?>>Editor</option>
                        <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password <?php echo $action === 'edit' ? '(leave blank to keep current)' : '*'; ?></label>
                <input type="password" id="password" name="password" <?php echo $action === 'add' ? 'required' : ''; ?>>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i> <?php echo $action === 'add' ? 'Create User' : 'Update User'; ?>
                </button>
                <a href="<?php echo ADMIN_URL; ?>/users.php" class="btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
    
    <?php
    require_once 'includes/footer.php';
    
} else {
    $page_title = 'Manage Users';
    
    if (isset($_GET['success'])) {
        $success = $_GET['success'];
    }
    
    $query = "SELECT * FROM users ORDER BY created_at DESC";
    $result = $conn->query($query);
    $users = $result->fetch_all(MYSQLI_ASSOC);
    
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
        <a href="<?php echo ADMIN_URL; ?>/users.php?action=add" class="btn-primary">
            <i class="fas fa-plus"></i> Add New User
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><span class="badge badge-role"><?php echo ucfirst($user['role']); ?></span></td>
                        <td><?php echo timeAgo($user['created_at']); ?></td>
                        <td class="table-actions">
                            <a href="<?php echo ADMIN_URL; ?>/users.php?action=edit&id=<?php echo $user['id']; ?>" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <?php if ($user['id'] !== $_SESSION['user_id']): ?>
                            <a href="<?php echo ADMIN_URL; ?>/users.php?action=delete&id=<?php echo $user['id']; ?>" class="btn-icon btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this user?')">
                                <i class="fas fa-trash"></i>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">No users found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php
    require_once 'includes/footer.php';
}
?>
