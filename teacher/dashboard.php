<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('teacher');

$teacherId = getCurrentUser();

// Stats
$subjectCount = $pdo->prepare("SELECT COUNT(*) FROM teacher_subjects WHERE teacher_id = ?");
$subjectCount->execute([$teacherId]);
$subjectCount = $subjectCount->fetchColumn();

$assignmentCount = $pdo->prepare("SELECT COUNT(*) FROM assignments WHERE teacher_id = ?");
$assignmentCount->execute([$teacherId]);
$assignmentCount = $assignmentCount->fetchColumn();

$pendingCount = $pdo->prepare("
    SELECT COUNT(*) FROM submissions s 
    JOIN assignments a ON s.assignment_id = a.id 
    WHERE a.teacher_id = ? AND s.status = 'pending'
");
$pendingCount->execute([$teacherId]);
$pendingCount = $pendingCount->fetchColumn();

// Analytics Data: Submissions per Assignment
$analyticsQuery = $pdo->prepare("
    SELECT a.title, COUNT(s.id) as submission_count 
    FROM assignments a 
    LEFT JOIN submissions s ON a.id = s.assignment_id 
    WHERE a.teacher_id = ? 
    GROUP BY a.id 
    LIMIT 5
");
$analyticsQuery->execute([$teacherId]);
$analyticsData = $analyticsQuery->fetchAll(PDO::FETCH_ASSOC);

$labels = json_encode(array_column($analyticsData, 'title'));
$data = json_encode(array_column($analyticsData, 'submission_count'));
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - Assignment System</title>
    <link rel="stylesheet" href="../index.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h1>Dashboard Overview</h1>
                        <p style="color: var(--text-light);">Welcome back, manage your academic activities.</p>
                    </div>
                    <a href="create_assignment.php" class="btn btn-primary">
                        + New Assignment
                    </a>
                </div>

                <div class="dashboard-grid">
                    <div class="stat-card delay-100">
                        <div class="stat-value"><?php echo $subjectCount; ?></div>
                        <div class="stat-label">Active Subjects</div>
                    </div>
                    <div class="stat-card delay-200">
                        <div class="stat-value"><?php echo $assignmentCount; ?></div>
                        <div class="stat-label">Assignments Created</div>
                    </div>
                    <div class="stat-card delay-300">
                        <div class="stat-value" style="color: var(--warning-color);"><?php echo $pendingCount; ?></div>
                        <div class="stat-label">Pending Reviews</div>
                    </div>
                </div>

                <div class="card mt-4 fade-in delay-300">
                    <h3>Submission Analytics</h3>
                    <p style="color: var(--text-light); margin-bottom: 1rem;">Recent assignment submission performance
                    </p>
                    <div style="height: 300px;">
                        <canvas id="submissionChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('submissionChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo $labels; ?>,
                datasets: [{
                    label: 'Submissions',
                    data: <?php echo $data; ?>,
                    backgroundColor: 'rgba(99, 102, 241, 0.5)',
                    borderColor: 'rgba(99, 102, 241, 1)',
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    </script>
</body>

</html>