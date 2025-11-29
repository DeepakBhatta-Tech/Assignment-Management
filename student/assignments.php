<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('student');

$studentId = getCurrentUser();
$subjectId = $_GET['subject_id'] ?? null;

$query = "
    SELECT a.*, sub.subject_name, s.status as submission_status 
    FROM assignments a 
    JOIN subjects sub ON a.subject_id = sub.id 
    JOIN students st ON sub.semester_id = st.semester_id 
    LEFT JOIN submissions s ON a.id = s.assignment_id AND s.student_id = ? 
    WHERE st.user_id = ?
";

$params = [$studentId, $studentId];

if ($subjectId) {
    $query .= " AND a.subject_id = ?";
    $params[] = $subjectId;
}

$query .= " ORDER BY a.due_date DESC";

$assignments = $pdo->prepare($query);
$assignments->execute($params);
$assignments = $assignments->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Assignments - Student</title>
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
            <h2>Assignments</h2>
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Title</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assignments as $assign): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($assign['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($assign['title']); ?></td>
                            <td><?php echo date('M d, Y H:i', strtotime($assign['due_date'])); ?></td>
                            <td>
                                <?php if ($assign['submission_status']): ?>
                                    <span style="
                                    padding: 0.25rem 0.5rem; 
                                    border-radius: 999px; 
                                    font-size: 0.75rem; 
                                    font-weight: 600;
                                    background-color: <?php
                                    echo $assign['submission_status'] == 'approved' ? '#d1fae5' :
                                        ($assign['submission_status'] == 'rejected' ? '#fee2e2' : '#fef3c7');
                                    ?>;
                                    color: <?php
                                    echo $assign['submission_status'] == 'approved' ? '#065f46' :
                                        ($assign['submission_status'] == 'rejected' ? '#991b1b' : '#92400e');
                                    ?>;
                                ">
                                        <?php echo ucfirst($assign['submission_status']); ?>
                                    </span>
                                <?php else: ?>
                                    <span style="color: var(--text-light); font-size: 0.875rem;">Not Submitted</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="submit_assignment.php?id=<?php echo $assign['id']; ?>" class="btn btn-primary"
                                    style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                    <?php echo $assign['submission_status'] ? 'View / Edit' : 'Submit'; ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>