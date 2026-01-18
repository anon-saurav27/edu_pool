<?php
require_once '../includes/db_connect.php';

// Session management
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check admin authentication
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Get user ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if($id <= 0) {
    header('Location: users.php');
    exit;
}

// Fetch user details to verify existence
$user_query = "SELECT * FROM users WHERE id = ?";
$stmt = $mysqli->prepare($user_query);
$stmt->bind_param("i", $id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();
$stmt->close();

if(!$user) {
    header('Location: users.php');
    exit;
}

// Prevent deletion of the current admin user (basic protection)
if(isset($_SESSION['admin_email']) && $user['email'] === $_SESSION['admin_email']) {
    header('Location: users.php?error=cannot_delete_self');
    exit;
}

// Handle deletion
if(isset($_POST['confirm_delete'])) {
    // Delete user
    $delete_query = "DELETE FROM users WHERE id = ?";
    $delete_stmt = $mysqli->prepare($delete_query);
    $delete_stmt->bind_param("i", $id);
    
    if($delete_stmt->execute()) {
        $delete_stmt->close();
        header('Location: users.php?success=delete');
        exit;
    } else {
        $error = 'Error deleting user: ' . $mysqli->error;
        $delete_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User - EduPool Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .delete-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 40px;
            text-align: center;
        }
        .delete-icon {
            font-size: 4em;
            color: #dc3545;
            margin-bottom: 20px;
        }
        .delete-title {
            color: #dc3545;
            margin-bottom: 20px;
        }
        .user-details {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin: 20px 0;
            text-align: left;
        }
        .user-detail-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #dee2e6;
        }
        .user-detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .user-detail-label {
            font-weight: 600;
            color: #495057;
        }
        .user-detail-value {
            color: #6c757d;
        }
        .warning-text {
            color: #dc3545;
            font-weight: 600;
            margin: 20px 0;
        }
        .action-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 30px;
        }
        .role-badge {
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 600;
        }
        .role-admin {
            background: #dc3545;
            color: white;
        }
        .role-user {
            background: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section">
        <div class="container admin-container">
            <div class="admin-header">
                <h1>Delete User</h1>
                <a href="users.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to List</a>
            </div>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="delete-container">
                <div class="delete-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                
                <h2 class="delete-title">Confirm User Deletion</h2>
                
                <p>Are you sure you want to delete this user? This action cannot be undone.</p>
                
                <div class="user-details">
                    <div class="user-detail-item">
                        <span class="user-detail-label">Name:</span>
                        <span class="user-detail-value"><?php echo htmlspecialchars($user['name']); ?></span>
                    </div>
                    <div class="user-detail-item">
                        <span class="user-detail-label">Email:</span>
                        <span class="user-detail-value"><?php echo htmlspecialchars($user['email']); ?></span>
                    </div>
                    <div class="user-detail-item">
                        <span class="user-detail-label">Phone:</span>
                        <span class="user-detail-value"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></span>
                    </div>
                    <div class="user-detail-item">
                        <span class="user-detail-label">Role:</span>
                        <span class="user-detail-value">
                            <span class="role-badge role-<?php echo $user['role']; ?>">
                                <?php echo ucfirst($user['role']); ?>
                            </span>
                        </span>
                    </div>
                    <div class="user-detail-item">
                        <span class="user-detail-label">Created:</span>
                        <span class="user-detail-value"><?php echo date('M d, Y g:i A', strtotime($user['created_at'])); ?></span>
                    </div>
                    <?php if($user['updated_at']): ?>
                    <div class="user-detail-item">
                        <span class="user-detail-label">Last Updated:</span>
                        <span class="user-detail-value"><?php echo date('M d, Y g:i A', strtotime($user['updated_at'])); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="warning-text">
                    <i class="fas fa-exclamation-circle"></i>
                    Warning: This will permanently delete the user and all associated data.
                </div>
                
                <form method="POST" onsubmit="return confirmDeletion()">
                    <div class="action-buttons">
                        <a href="users.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <button type="submit" name="confirm_delete" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete User
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
    
    <script>
        function confirmDeletion() {
            return confirm('Are you absolutely sure you want to delete this user? This action cannot be undone!');
        }
        
        // Add keyboard shortcut for quick actions
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                window.location.href = 'users.php';
            }
        });
    </script>
</body>
</html>
<?php $mysqli->close(); ?>
