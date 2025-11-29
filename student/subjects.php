<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('student');

$studentId = getCurrentUser();

$subjects = $pdo->prepare("
    SELECT sub.*, u.name as teacher_name 
    FROM subjects sub 
    JOIN students st ON sub.semester_id = st.semester_id 
    LEFT JOIN teacher_subjects ts ON sub.id = ts.subject_id 
    LEFT JOIN users u ON ts.teacher_id = u.id 
    WHERE st.user_id = ?
");
$subjects->execute([$studentId]);
$subjects = $subjects->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Subjects - Student</title>
    <link rel="stylesheet" href="../index.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-brand">Student Dashboard</div>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link">Back to Dashboard</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2>My Subjects</h2>
            <table>
                <thead>
                    <tr>
                        <th>Subject Code</th>
                        <th>Subject Name</th>
                        <th>Teacher</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $sub): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($sub['subject_code']); ?></td>
                            <td><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($sub['teacher_name'] ?? 'Not Assigned'); ?></td>
                            <td>
                                <a href="assignments.php?subject_id=<?php echo $sub['id']; ?>" class="btn btn-primary"
                                    style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">View Assignments</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>