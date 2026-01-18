<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

// Pagination settings
$records_per_page = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $records_per_page;

// Search functionality
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$search_condition = '';
$search_params = [];

if (!empty($search)) {
    $search_condition = "WHERE courses.name LIKE ? OR universities.name LIKE ? OR courses.eligibility LIKE ? OR courses.career_opportunities LIKE ?";
    $search_params = ["%$search%", "%$search%", "%$search%", "%$search%"];
}

// Count total records
$count_query = "SELECT COUNT(*) as total FROM courses JOIN universities ON courses.university_id = universities.id $search_condition";
$count_stmt = $mysqli->prepare($count_query);
if (!empty($search_params)) {
    $count_stmt->bind_param('ssss', $search_params[0], $search_params[1], $search_params[2], $search_params[3]);
}
$count_stmt->execute();
$total_records = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $records_per_page);
$count_stmt->close();

// Fetch courses with university names and pagination
$query = "SELECT courses.*, universities.name AS university_name 
          FROM courses 
          JOIN universities ON courses.university_id = universities.id 
          $search_condition
          ORDER BY courses.name LIMIT ? OFFSET ?";
$stmt = $mysqli->prepare($query);
if (!empty($search_params)) {
    $stmt->bind_param('ssssii', $search_params[0], $search_params[1], $search_params[2], $search_params[3], $records_per_page, $offset);
} else {
    $stmt->bind_param('ii', $records_per_page, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Courses - EduPool Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container {
            padding: 40px 0;
        }
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 15px 20px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #495057;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .actions {
            display: flex;
            gap: 10px;
        }
        .actions a {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            text-align: center;
        }
        .edit-btn {
            background: #17a2b8;
            color: white;
        }
        .syllabus-btn {
            background: #28a745;
            color: white;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
        }
        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>
    
    <section class="section admin-container">
        <div class="container">
            <div class="admin-header">
                <h1>Manage Courses</h1>
                <a href="add_course.php" class="btn">Add New Course</a>
            </div>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php 
                    if($_GET['success'] == 'add') echo "Course added successfully!";
                    if($_GET['success'] == 'edit') echo "Course updated successfully!";
                    if($_GET['success'] == 'delete') echo "Course deleted successfully!";
                    ?>
                </div>
            <?php endif; ?>
            
            <!-- Statistics -->
            <div class="stats-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 20px;">
                <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); text-align: center;">
                    <div class="stat-number" style="font-size: 2em; font-weight: bold; color: #007bff;"><?php echo $total_records; ?></div>
                    <div class="stat-label" style="color: #6c757d; margin-top: 5px;">Total Courses</div>
                </div>
            </div>
            
            <!-- Search -->
            <div class="search-container" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); margin-bottom: 20px;">
                <form method="GET" class="search-form" style="display: flex; gap: 10px; align-items: center;">
                    <input type="text" name="search" class="search-input" style="flex: 1; padding: 10px 15px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px;" placeholder="Search by course name, university, eligibility, or career opportunities..." value="<?php echo htmlspecialchars($search); ?>">
                    <button type="submit" class="search-btn" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;"><i class="fas fa-search"></i> Search</button>
                    <?php if (!empty($search)): ?>
                        <a href="courses.php" class="clear-btn" style="background: #6c757d; color: white; border: none; padding: 10px 15px; border-radius: 5px; cursor: pointer; text-decoration: none;"><i class="fas fa-times"></i> Clear</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>SN No.</th>
                            <th>Name</th>
                            <th>University</th>
                            <th>Duration</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $serial = 1;
                        while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $serial++; ?></td>
                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                            <td><?php echo htmlspecialchars($row['university_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['duration']); ?></td>
                            <td class="actions">
                                <a href="edit_course.php?id=<?php echo $row['id']; ?>" class="edit-btn">Edit</a>
                                <a href="syllabus_view.php?id=<?php echo $row['id']; ?>" class="syllabus-btn">View Syllabus</a>
                                <a href="manage_syllabus_new.php?id=<?php echo $row['id']; ?>" class="syllabus-btn">Manage Syllabus</a>
                                <a href="delete_course.php?id=<?php echo $row['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this course?')">Delete</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <div class="pagination" style="display: flex; justify-content: center; align-items: center; gap: 10px; margin-top: 20px;">
                <?php if ($page > 1): ?>
                    <a href="?page=1<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff;">First</a>
                    <a href="?page=<?php echo $page - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff;">Previous</a>
                <?php endif; ?>
                
                <?php
                $start_page = max(1, $page - 2);
                $end_page = min($total_pages, $page + 2);
                
                for ($i = $start_page; $i <= $end_page; $i++):
                ?>
                    <?php if ($i == $page): ?>
                        <span style="padding: 8px 12px; background: #007bff; color: white; border-radius: 4px; border: 1px solid #007bff;"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="?page=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff;"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <?php if ($page < $total_pages): ?>
                    <a href="?page=<?php echo $page + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff;">Next</a>
                    <a href="?page=<?php echo $total_pages; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?>" style="padding: 8px 12px; border: 1px solid #ddd; border-radius: 4px; text-decoration: none; color: #007bff;">Last</a>
                <?php endif; ?>
            </div>
            
            <div style="text-align: center; margin-top: 10px; color: #6c757d;">
                Showing <?php echo $offset + 1; ?> to <?php echo min($offset + $records_per_page, $total_records); ?> of <?php echo $total_records; ?> courses
            </div>
            <?php endif; ?>
        </div>
    </section>
    
    <?php require_once 'includes/footer.php'; ?>
</body>
</html>
<?php $mysqli->close(); ?>