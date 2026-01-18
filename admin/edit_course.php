<?php
require_once '../includes/auth_check.php';
require_once '../includes/db_connect.php';

$error = '';
$course = null;
$universities = [];

// Get course ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Fetch course data
$stmt = $mysqli->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$course = $result->fetch_assoc();
$stmt->close();

if (!$course) {
    header('Location: courses.php');
    exit;
}

// Fetch universities for dropdown
$uniQuery = "SELECT id, name FROM universities";
$uniResult = $mysqli->query($uniQuery);
while ($row = $uniResult->fetch_assoc()) {
    $universities[] = $row;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $duration = $_POST['duration'];
    $eligibility = $_POST['eligibility'];
    $career_opportunities = $_POST['career_opportunities'];
    $required_documents = $_POST['required_documents'];
    $university_id = intval($_POST['university_id']);

    $stmt = $mysqli->prepare("UPDATE courses SET 
        name = ?, duration = ?, eligibility = ?, 
        career_opportunities = ?, required_documents = ?, university_id = ? 
        WHERE id = ?");

    $stmt->bind_param(
        'sssssii',
        $name,
        $duration,
        $eligibility,
        $career_opportunities,
        $required_documents,
        $university_id,
        $id
    );

    if ($stmt->execute()) {
        header('Location: courses.php?success=edit');
        exit;
    } else {
        $error = 'Error updating course: ' . $stmt->error;
    }
    $stmt->close();
}
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course - EduPool Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-form {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 30px;
            max-width: 800px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #495057;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 16px;
        }

        .form-group textarea {
            min-height: 100px;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            border-color: #007BFF;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 30px;
        }

        .error {
            color: #dc3545;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8d7da;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <?php require_once 'includes/header.php'; ?>

    <section class="section">
        <div class="container">
            <div class="admin-header">
                <h1>Edit Course</h1>
                <a href="courses.php" class="btn">Back to List</a>
            </div>

            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>

            <div class="admin-form">
                <form method="POST">
                    <div class="form-group">
                        <label for="name">Course Name *</label>
                        <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($course['name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="duration">Duration *</label>
                        <input type="text" name="duration" id="duration" value="<?php echo htmlspecialchars($course['duration']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="university_id">University *</label>
                        <select name="university_id" id="university_id" required>
                            <?php foreach ($universities as $uni): ?>
                                <option value="<?php echo $uni['id']; ?>" <?php echo $uni['id'] == $course['university_id'] ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($uni['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="eligibility">Eligibility Criteria *</label>
                        <textarea name="eligibility" id="eligibility" required><?php echo htmlspecialchars($course['eligibility']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="career_opportunities">Career Opportunities *</label>
                        <textarea name="career_opportunities" id="career_opportunities" required><?php echo htmlspecialchars($course['career_opportunities']); ?></textarea>
                    </div>

                    <div class="form-group">
                        <label for="required_documents">Required Documents *</label>
                        <textarea name="required_documents" id="required_documents" required><?php echo htmlspecialchars($course['required_documents']); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label for="term_system">Term System *</label>
                        <select name="term_system" id="term_system" required>
                            <option value="semester" <?php echo ($course['term_system'] ?? '') == 'semester' ? 'selected' : ''; ?>>Semester System</option>
                            <option value="year" <?php echo ($course['term_system'] ?? '') == 'year' ? 'selected' : ''; ?>>Year System</option>
                        </select>
                    </div>

                    <div class="form-actions">
                        <a href="courses.php" class="btn" style="background: #6c757d;">Cancel</a>
                        <button type="submit" class="btn">Update Course</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <?php require_once 'includes/footer.php'; ?>
</body>

</html>