<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('teacher');

$teacherId = getCurrentUser();
$message = '';
$preselectedSubjectId = $_GET['subject_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectId = $_POST['subject_id'] ?? '';
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $dueDate = $_POST['due_date'] ?? '';

    // File Upload Handling
    $filePath = null;
    if (isset($_FILES['assignment_file']) && $_FILES['assignment_file']['error'] == 0) {
        $uploadDir = '../uploads/';
        $fileName = time() . '_' . basename($_FILES['assignment_file']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['assignment_file']['tmp_name'], $targetPath)) {
            $filePath = $fileName;
        }
    }

    if (!empty($subjectId) && !empty($title) && !empty($dueDate)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO assignments (title, description, subject_id, teacher_id, due_date, file_path) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $description, $subjectId, $teacherId, $dueDate, $filePath]);
            $message = "Assignment created successfully!";
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

$subjects = $pdo->prepare("
    SELECT sub.id, sub.subject_name, c.course_name, s.semester_name 
    FROM teacher_subjects ts 
    JOIN subjects sub ON ts.subject_id = sub.id 
    JOIN semesters s ON sub.semester_id = s.id 
    JOIN courses c ON s.course_id = c.id 
    WHERE ts.teacher_id = ?
");
$subjects->execute([$teacherId]);
$subjects = $subjects->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Assignment - Teacher</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="card">
                    <h2><i class="fas fa-plus-circle"></i> Create New Assignment</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label class="form-label">Select Subject</label>
                            <select name="subject_id" class="form-control" required>
                                <option value="">-- Select Subject --</option>
                                <?php foreach ($subjects as $sub): ?>
                                    <option value="<?php echo $sub['id']; ?>" <?php echo $preselectedSubjectId == $sub['id'] ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($sub['course_name'] . ' - ' . $sub['semester_name'] . ' : ' . $sub['subject_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Assignment Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="4"></textarea>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Due Date</label>
                            <input type="datetime-local" name="due_date" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Attach File (Optional)</label>
                            <input type="file" name="assignment_file" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create
                            Assignment</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>