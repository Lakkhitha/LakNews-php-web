<?php
require_once '../config/config.php';
require_once '../includes/functions.php';

checkAdmin();

$page_title = 'Contact Messages';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$success = '';
$error = '';

if ($action === 'delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM contact_messages WHERE id = $id";
    if ($conn->query($query)) {
        $success = 'Message deleted successfully!';
        $action = 'list';
    } else {
        $error = 'Failed to delete message.';
    }
}

if ($action === 'mark_read' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "UPDATE contact_messages SET status = 'read' WHERE id = $id";
    if ($conn->query($query)) {
        $success = 'Message marked as read!';
        $action = 'view';
    }
}

if ($action === 'view' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM contact_messages WHERE id = $id";
    $result = $conn->query($query);
    $message = $result->fetch_assoc();
    
    if (!$message) {
        redirect(ADMIN_URL . '/messages.php');
    }
    
    if ($message['status'] === 'unread') {
        $conn->query("UPDATE contact_messages SET status = 'read' WHERE id = $id");
    }
    
    require_once 'includes/header.php';
    ?>
    
    <div class="page-actions">
        <a href="<?php echo ADMIN_URL; ?>/messages.php" class="btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Messages
        </a>
        <a href="<?php echo ADMIN_URL; ?>/messages.php?action=delete&id=<?php echo $message['id']; ?>" class="btn-danger" onclick="return confirm('Are you sure you want to delete this message?')">
            <i class="fas fa-trash"></i> Delete Message
        </a>
    </div>
    
    <div class="message-detail">
        <div class="message-header">
            <h2><?php echo htmlspecialchars($message['subject']); ?></h2>
            <span class="badge badge-<?php echo $message['status']; ?>"><?php echo ucfirst($message['status']); ?></span>
        </div>
        
        <div class="message-info">
            <div class="info-row">
                <strong><i class="fas fa-user"></i> From:</strong>
                <span><?php echo htmlspecialchars($message['name']); ?></span>
            </div>
            <div class="info-row">
                <strong><i class="fas fa-envelope"></i> Email:</strong>
                <span><a href="mailto:<?php echo htmlspecialchars($message['email']); ?>"><?php echo htmlspecialchars($message['email']); ?></a></span>
            </div>
            <?php if (!empty($message['phone'])): ?>
            <div class="info-row">
                <strong><i class="fas fa-phone"></i> Phone:</strong>
                <span><?php echo htmlspecialchars($message['phone']); ?></span>
            </div>
            <?php endif; ?>
            <div class="info-row">
                <strong><i class="fas fa-clock"></i> Received:</strong>
                <span><?php echo formatDate($message['created_at']); ?></span>
            </div>
        </div>
        
        <div class="message-content">
            <h3>Message:</h3>
            <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
        </div>
    </div>
    
    <?php
    require_once 'includes/footer.php';
    
} else {
    if (isset($_GET['success'])) {
        $success = $_GET['success'];
    }
    
    $query = "SELECT * FROM contact_messages ORDER BY created_at DESC";
    $result = $conn->query($query);
    $messages = $result->fetch_all(MYSQLI_ASSOC);
    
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
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Received</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($messages)): ?>
                    <?php foreach ($messages as $msg): ?>
                    <tr class="<?php echo $msg['status'] === 'unread' ? 'unread-row' : ''; ?>">
                        <td><?php echo $msg['id']; ?></td>
                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                        <td><?php echo htmlspecialchars($msg['phone']); ?></td>
                        <td><?php echo truncate($msg['subject'], 40); ?></td>
                        <td><span class="badge badge-<?php echo $msg['status']; ?>"><?php echo ucfirst($msg['status']); ?></span></td>
                        <td><?php echo timeAgo($msg['created_at']); ?></td>
                        <td class="table-actions">
                            <a href="<?php echo ADMIN_URL; ?>/messages.php?action=view&id=<?php echo $msg['id']; ?>" class="btn-icon" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?php echo ADMIN_URL; ?>/messages.php?action=delete&id=<?php echo $msg['id']; ?>" class="btn-icon btn-danger" title="Delete" onclick="return confirm('Are you sure you want to delete this message?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center">No messages found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <?php
    require_once 'includes/footer.php';
}
?>
