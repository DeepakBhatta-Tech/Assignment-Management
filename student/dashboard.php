<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('student');

$studentId = getCurrentUser();

// Get Student's Semester
$semester = $pdo->prepare("
    SELECT s.semester_name, c.course_name 
    FROM students st 
    JOIN semesters s ON st.semester_id = s.id 
    JOIN courses c ON s.course_id = c.id 
    WHERE st.user_id = ?
");
$semester->execute([$studentId]);
$semesterInfo = $semester->fetch();

// Stats
$pendingAssignments = $pdo->prepare("
    SELECT COUNT(*) FROM assignments a 
    JOIN subjects sub ON a.subject_id = sub.id 
    JOIN students st ON sub.semester_id = st.semester_id 
    WHERE st.user_id = ? 
    AND a.id NOT IN (SELECT assignment_id FROM submissions WHERE student_id = ?)
");
$pendingAssignments->execute([$studentId, $studentId]);
$pendingAssignments = $pendingAssignments->fetchColumn();

$submittedAssignments = $pdo->prepare("SELECT COUNT(*) FROM submissions WHERE student_id = ?");
$submittedAssignments->execute([$studentId]);
$submittedAssignments = $submittedAssignments->fetchColumn();

// Recent Activity (Last 3 submissions)
$recentActivity = $pdo->prepare("
    SELECT a.title, s.submitted_at, s.status 
    FROM submissions s 
    JOIN assignments a ON s.assignment_id = a.id 
    WHERE s.student_id = ? 
    ORDER BY s.submitted_at DESC 
    LIMIT 3
");
$recentActivity->execute([$studentId]);
$activities = $recentActivity->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - Assignment System</title>
    <link rel="stylesheet" href="../index.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-brand">Student Portal</div>
        <div class="nav-links">
            <a href="dashboard.php" class="nav-link active">Dashboard</a>
            <a href="subjects.php" class="nav-link">My Subjects</a>
            <a href="assignments.php" class="nav-link">Assignments</a>
            <a href="../logout.php" class="btn btn-danger" style="padding: 0.5rem 1rem; font-size: 0.85rem;">Logout</a>
        </div>
    </nav>

    <div class="container fade-in">
        <div class="flex justify-between items-center mb-4">
            <div>
                <h1>My Progress</h1>
                <p style="color: var(--text-light);">
                    <?php echo htmlspecialchars($semesterInfo['course_name'] . ' - ' . $semesterInfo['semester_name']); ?>
                </p>
            </div>
            <div style="text-align: right;">
                <span style="display: block; font-size: 0.85rem; color: var(--text-light);">Current Date</span>
                <span style="font-weight: 600;"><?php echo date('F j, Y'); ?></span>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="stat-card delay-100">
                <div class="stat-value" style="color: var(--warning-color);"><?php echo $pendingAssignments; ?></div>
                <div class="stat-label">Pending Assignments</div>
            </div>
            <div class="stat-card delay-200">
                <div class="stat-value" style="color: var(--secondary-color);"><?php echo $submittedAssignments; ?>
                </div>
                <div class="stat-label">Completed Tasks</div>
            </div>
            <div class="stat-card delay-300"
                style="background: linear-gradient(135deg, var(--primary-color), var(--primary-hover)); color: white;">
                <div class="stat-value" style="color: white;">
                    <?php
                    $total = $pendingAssignments + $submittedAssignments;
                    echo $total > 0 ? round(($submittedAssignments / $total) * 100) . '%' : '0%';
                    ?>
                </div>
                <div class="stat-label" style="color: rgba(255,255,255,0.8);">Completion Rate</div>
            </div>
        </div>

        <div class="card mt-4 fade-in delay-300">
            <h3>Recent Activity</h3>
            <div class="table-container" style="margin-top: 1rem; box-shadow: none; border: none;">
                <table>
                    <thead>
                        <tr>
                            <th>Assignment</th>
                            <th>Submitted On</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($activities) > 0): ?>
                            <?php foreach ($activities as $activity): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($activity['title']); ?></td>
                                    <td><?php echo date('M j, H:i', strtotime($activity['submitted_at'])); ?></td>
                                    <td>
                                        <?php
                                        $statusColor = match ($activity['status']) {
                                            'approved' => 'var(--secondary-color)',
                                            'rejected' => 'var(--accent-color)',
                                            default => 'var(--warning-color)'
                                        };
                                        ?>
                                        <span
                                            style="color: <?php echo $statusColor; ?>; font-weight: 600; text-transform: capitalize;">
                                            <?php echo htmlspecialchars($activity['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" style="text-align: center; color: var(--text-light);">No recent activity
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>