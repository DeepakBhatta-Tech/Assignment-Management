<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subjectName = $_POST['subject_name'] ?? '';
    $subjectCode = $_POST['subject_code'] ?? '';
    $semesterId = $_POST['semester_id'] ?? '';

    if (!empty($subjectName) && !empty($subjectCode) && !empty($semesterId)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO subjects (subject_name, subject_code, semester_id) VALUES (?, ?, ?)");
            $stmt->execute([$subjectName, $subjectCode, $semesterId]);
            $message = "Subject added successfully!";
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

$semesters = $pdo->query("SELECT s.*, c.course_name FROM semesters s JOIN courses c ON s.course_id = c.id ORDER BY c.course_name, s.semester_name")->fetchAll();
$subjects = $pdo->query("SELECT sub.*, s.semester_name, c.course_name FROM subjects sub JOIN semesters s ON sub.semester_id = s.id JOIN courses c ON s.course_id = c.id ORDER BY sub.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Add Subject - Admin</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="card">
                    <h2><i class="fas fa-plus-circle"></i> Add New Subject</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Select Semester</label>
                            <select name="semester_id" class="form-control" required>
                                <option value="">-- Select Semester --</option>
                                <?php foreach ($semesters as $sem): ?>
                                    <option value="<?php echo $sem['id']; ?>">
                                        <?php echo htmlspecialchars($sem['course_name'] . ' - ' . $sem['semester_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject Name</label>
                            <input type="text" name="subject_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Subject Code</label>
                            <input type="text" name="subject_code" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Add Subject</button>
                    </form>
                </div>

                <div class="card mt-4">
                    <h3><i class="fas fa-list"></i> Existing Subjects</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>Subject</th>
                                    <th>Course/Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subjects as $sub): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($sub['subject_code']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['course_name'] . ' - ' . $sub['semester_name']); ?>
                                        </td>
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