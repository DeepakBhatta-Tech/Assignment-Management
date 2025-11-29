<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('teacher');

$teacherId = getCurrentUser();

$subjects = $pdo->prepare("
    SELECT sub.*, c.course_name, s.semester_name 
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
    <title>My Subjects - Teacher</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="card">
                    <h2><i class="fas fa-book-open"></i> My Assigned Subjects</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Subject Code</th>
                                    <th>Subject Name</th>
                                    <th>Course</th>
                                    <th>Semester</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subjects as $sub): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($sub['subject_code']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['course_name']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['semester_name']); ?></td>
                                        <td>
                                            <a href="create_assignment.php?subject_id=<?php echo $sub['id']; ?>"
                                                class="btn btn-primary"
                                                style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                                <i class="fas fa-plus"></i> Add Assignment
                                            </a>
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