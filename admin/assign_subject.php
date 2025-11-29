<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teacherId = $_POST['teacher_id'] ?? '';
    $subjectId = $_POST['subject_id'] ?? '';

    if (!empty($teacherId) && !empty($subjectId)) {
        try {
            // Check if already assigned
            $check = $pdo->prepare("SELECT * FROM teacher_subjects WHERE teacher_id = ? AND subject_id = ?");
            $check->execute([$teacherId, $subjectId]);

            if ($check->rowCount() > 0) {
                $message = "This subject is already assigned to this teacher.";
            } else {
                $stmt = $pdo->prepare("INSERT INTO teacher_subjects (teacher_id, subject_id) VALUES (?, ?)");
                $stmt->execute([$teacherId, $subjectId]);
                $message = "Subject assigned successfully!";
            }
        } catch (PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

$teachers = $pdo->query("SELECT * FROM users WHERE role = 'teacher'")->fetchAll();
$subjects = $pdo->query("SELECT sub.*, s.semester_name, c.course_name FROM subjects sub JOIN semesters s ON sub.semester_id = s.id JOIN courses c ON s.course_id = c.id ORDER BY c.course_name, s.semester_name")->fetchAll();
$assignments = $pdo->query("SELECT ts.id, u.name as teacher_name, sub.subject_name, c.course_name, s.semester_name FROM teacher_subjects ts JOIN users u ON ts.teacher_id = u.id JOIN subjects sub ON ts.subject_id = sub.id JOIN semesters s ON sub.semester_id = s.id JOIN courses c ON s.course_id = c.id ORDER BY ts.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Assign Subject - Admin</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="card">
                    <h2><i class="fas fa-link"></i> Assign Subject to Teacher</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Select Teacher</label>
                            <select name="teacher_id" class="form-control" required>
                                <option value="">-- Select Teacher --</option>
                                <?php foreach ($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>">
                                        <?php echo htmlspecialchars($teacher['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Select Subject</label>
                            <select name="subject_id" class="form-control" required>
                                <option value="">-- Select Subject --</option>
                                <?php foreach ($subjects as $sub): ?>
                                    <option value="<?php echo $sub['id']; ?>">
                                        <?php echo htmlspecialchars($sub['course_name'] . ' - ' . $sub['semester_name'] . ' : ' . $sub['subject_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-check"></i> Assign
                            Subject</button>
                    </form>
                </div>

                <div class="card mt-4">
                    <h3><i class="fas fa-tasks"></i> Current Assignments</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Teacher</th>
                                    <th>Subject</th>
                                    <th>Course/Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($assignments as $assign): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($assign['teacher_name']); ?></td>
                                        <td><?php echo htmlspecialchars($assign['subject_name']); ?></td>
                                        <td><?php echo htmlspecialchars($assign['course_name'] . ' - ' . $assign['semester_name']); ?>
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