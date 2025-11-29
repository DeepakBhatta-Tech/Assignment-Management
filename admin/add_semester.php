<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $semesterName = $_POST['semester_name'] ?? '';
    $courseId = $_POST['course_id'] ?? '';

    if (!empty($semesterName) && !empty($courseId)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO semesters (semester_name, course_id) VALUES (?, ?)");
            $stmt->execute([$semesterName, $courseId]);
            $message = "Semester added successfully!";
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

$courses = $pdo->query("SELECT * FROM courses")->fetchAll();
$semesters = $pdo->query("SELECT s.*, c.course_name FROM semesters s JOIN courses c ON s.course_id = c.id ORDER BY s.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Semester - Admin</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="card">
                    <h2><i class="fas fa-plus-circle"></i> Add New Semester</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Select Course</label>
                            <select name="course_id" class="form-control" required>
                                <option value="">-- Select Course --</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?php echo $course['id']; ?>">
                                        <?php echo htmlspecialchars($course['course_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Semester Name (e.g., First Semester)</label>
                            <input type="text" name="semester_name" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Semester</button>
                    </form>
                </div>

                <div class="card mt-4">
                    <h3><i class="fas fa-list"></i> Existing Semesters</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Course</th>
                                    <th>Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($semesters as $sem): ?>
                                    <tr>
                                        <td><?php echo $sem['id']; ?></td>
                                        <td><?php echo htmlspecialchars($sem['course_name']); ?></td>
                                        <td><?php echo htmlspecialchars($sem['semester_name']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>