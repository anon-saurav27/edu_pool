<?php
require_once '../includes/db_connect.php';

// Start output buffering
ob_start();

// Check admin authentication
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Handle message actions
if(isset($_POST['action'])) {
    $action = $_POST['action'];
    $message_id = intval($_POST['message_id']);
    
    if($action === 'mark_read') {
        $stmt = $mysqli->prepare("UPDATE contact_messages SET status = 'read' WHERE id = ?");
        $stmt->bind_param("i", $message_id);
        $stmt->execute();
    } elseif($action === 'mark_replied') {
        $stmt = $mysqli->prepare("UPDATE contact_messages SET status = 'replied' WHERE id = ?");
        $stmt->bind_param("i", $message_id);
        $stmt->execute();
    } elseif($action === 'delete') {
        $stmt = $mysqli->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->bind_param("i", $message_id);
        $stmt->execute();
    }
}

// Get contact messages with pagination
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$per_page = 10;
$offset = ($page - 1) * $per_page;

// Get total count
$total_result = $mysqli->query("SELECT COUNT(*) as total FROM contact_messages");
$total_messages = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_messages / $per_page);

// Get messages
$messages_query = "SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $mysqli->prepare($messages_query);
$stmt->bind_param("ii", $per_page, $offset);
$stmt->execute();
$messages_result = $stmt->get_result();

require_once 'includes/header.php';
?>

<main class="flex-1">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Contact Messages</h1>
            <p class="text-gray-600">Manage and respond to user inquiries</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Total Messages</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $total_messages; ?></p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-full">
                        <i class="fas fa-envelope text-2xl text-blue-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">New Messages</p>
                        <p class="text-3xl font-bold text-gray-900">
                            <?php 
                            $new_count = $mysqli->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'")->fetch_assoc()['count'];
                            echo $new_count;
                            ?>
                        </p>
                    </div>
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-clock text-2xl text-yellow-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Read Messages</p>
                        <p class="text-3xl font-bold text-gray-900">
                            <?php 
                            $read_count = $mysqli->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'read'")->fetch_assoc()['count'];
                            echo $read_count;
                            ?>
                        </p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-check text-2xl text-green-600"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 mb-1">Replied</p>
                        <p class="text-3xl font-bold text-gray-900">
                            <?php 
                            $replied_count = $mysqli->query("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'replied'")->fetch_assoc()['count'];
                            echo $replied_count;
                            ?>
                        </p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-full">
                        <i class="fas fa-reply text-2xl text-purple-600"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Messages Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h2 class="text-xl font-semibold text-gray-900">Messages</h2>
            </div>

            <?php if($messages_result->num_rows > 0): ?>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subject</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php while($message = $messages_result->fetch_assoc()): ?>
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($message['name']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo htmlspecialchars($message['email']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo htmlspecialchars($message['subject']); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900"><?php echo date('M j, Y H:i', strtotime($message['created_at'])); ?></div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            <?php 
                                            switch($message['status']) {
                                                case 'new':
                                                    echo 'bg-yellow-100 text-yellow-800';
                                                    break;
                                                case 'read':
                                                    echo 'bg-blue-100 text-blue-800';
                                                    break;
                                                case 'replied':
                                                    echo 'bg-green-100 text-green-800';
                                                    break;
                                            }
                                            ?>">
                                            <?php echo ucfirst($message['status']); ?>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <button onclick="viewMessage(<?php echo $message['id']; ?>)" class="text-blue-600 hover:text-blue-900">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                <input type="hidden" name="action" value="mark_read">
                                                <button type="submit" class="text-green-600 hover:text-green-900" title="Mark as Read">
                                                    <i class="fas fa-check"></i>
                                                </button>
                                            </form>
                                            <form method="POST" class="inline">
                                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                <input type="hidden" name="action" value="mark_replied">
                                                <button type="submit" class="text-purple-600 hover:text-purple-900" title="Mark as Replied">
                                                    <i class="fas fa-reply"></i>
                                                </button>
                                            </form>
                                            <form method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                                <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="text-red-600 hover:text-red-900" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if($total_pages > 1): ?>
                    <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6">
                        <div class="flex-1 flex justify-between sm:hidden">
                            <?php if($page > 1): ?>
                                <a href="?page=<?php echo $page - 1; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</a>
                            <?php endif; ?>
                            <?php if($page < $total_pages): ?>
                                <a href="?page=<?php echo $page + 1; ?>" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</a>
                            <?php endif; ?>
                        </div>
                        <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                            <div>
                                <p class="text-sm text-gray-700">
                                    Showing <span class="font-medium"><?php echo $offset + 1; ?></span> to <span class="font-medium"><?php echo min($offset + $per_page, $total_messages); ?></span> of <span class="font-medium"><?php echo $total_messages; ?></span> results
                                </p>
                            </div>
                            <div>
                                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px" aria-label="Pagination">
                                    <?php for($i = 1; $i <= $total_pages; $i++): ?>
                                        <a href="?page=<?php echo $i; ?>" class="relative inline-flex items-center px-4 py-2 border text-sm font-medium <?php echo $i == $page ? 'z-10 bg-indigo-50 border-indigo-500 text-indigo-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    <?php endfor; ?>
                                </nav>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-center py-12">
                    <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No messages yet</h3>
                    <p class="text-gray-500">Contact form messages will appear here when users submit inquiries.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Message Detail Modal -->
        <div id="messageModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Message Details</h3>
                        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    <div id="messageContent" class="mt-2">
                        <!-- Message content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function viewMessage(id) {
    // Fetch message details via AJAX
    fetch('get_message.php?id=' + id)
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                const message = data.message;
                document.getElementById('messageContent').innerHTML = `
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-semibold text-gray-900">From:</h4>
                            <p>${message.name} <${message.email}></p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Subject:</h4>
                            <p>${message.subject}</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Date:</h4>
                            <p>${new Date(message.created_at).toLocaleString()}</p>
                        </div>
                        <div>
                            <h4 class="font-semibold text-gray-900">Message:</h4>
                            <div class="bg-gray-50 p-4 rounded-md">
                                <p class="whitespace-pre-wrap">${message.message}</p>
                            </div>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button onclick="markAsRead(${id})" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-md">Mark as Read</button>
                            <button onclick="markAsReplied(${id})" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-md">Mark as Replied</button>
                        </div>
                    </div>
                `;
                document.getElementById('messageModal').classList.remove('hidden');
                
                // Mark as read automatically when viewed
                fetch('update_message.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'id=' + id + '&action=mark_read'
                });
            }
        });
}

function closeModal() {
    document.getElementById('messageModal').classList.add('hidden');
}

function markAsRead(id) {
    fetch('update_message.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + id + '&action=mark_read'
    }).then(() => location.reload());
}

function markAsReplied(id) {
    fetch('update_message.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'id=' + id + '&action=mark_replied'
    }).then(() => location.reload());
}
</script>

<?php require_once 'includes/footer.php'; ?>
