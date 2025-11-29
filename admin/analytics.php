<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

// Analytics Queries
$totalSubmissions = $pdo->query("SELECT COUNT(*) FROM submissions")->fetchColumn();
$pendingSubmissions = $pdo->query("SELECT COUNT(*) FROM submissions WHERE status = 'pending'")->fetchColumn();
$approvedSubmissions = $pdo->query("SELECT COUNT(*) FROM submissions WHERE status = 'approved'")->fetchColumn();
$rejectedSubmissions = $pdo->query("SELECT COUNT(*) FROM submissions WHERE status = 'rejected'")->fetchColumn();

// Recent Submissions
$recentSubmissions = $pdo->query("
    SELECT sub.id, u.name as student_name, a.title as assignment_title, sub.status, sub.submitted_at 
    FROM submissions sub 
    JOIN users u ON sub.student_id = u.id 
    JOIN assignments a ON sub.assignment_id = a.id 
    ORDER BY sub.submitted_at DESC LIMIT 10
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Analytics - Admin</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <h1><i class="fas fa-chart-pie"></i> Analytics Overview</h1>

                <div class="dashboard-grid" style="margin-bottom: 2rem;">
                    <div class="stat-card">
                        <div class="stat-value"><?php echo $totalSubmissions; ?></div>
                        <div class="stat-label">Total Submissions</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" style="color: var(--warning-color);"><?php echo $pendingSubmissions; ?>
                        </div>
                        <div class="stat-label">Pending Review</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" style="color: var(--secondary-color);">
                            <?php echo $approvedSubmissions; ?></div>
                        <div class="stat-label">Approved</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" style="color: var(--danger-color);"><?php echo $rejectedSubmissions; ?>
                        </div>
                        <div class="stat-label">Rejected</div>
                    </div>
                </div>

                <div class="card">
                    <h3><i class="fas fa-history"></i> Recent Activity</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Assignment</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSubmissions as $sub): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($sub['student_name']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['assignment_title']); ?></td>
                                        <td>
                                            <span style="
                                            padding: 0.25rem 0.5rem; 
                                            border-radius: 999px; 
                                            font-size: 0.75rem; 
                                            font-weight: 600;
                                            background-color: <?php
                                            echo $sub['status'] == 'approved' ? '#d1fae5' :
                                                ($sub['status'] == 'rejected' ? '#fee2e2' : '#fef3c7');
                                            ?>;
                                            color: <?php
                                            echo $sub['status'] == 'approved' ? '#065f46' :
                                                ($sub['status'] == 'rejected' ? '#991b1b' : '#92400e');
                                            ?>;
                                        ">
                                                <?php echo ucfirst($sub['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('M d, Y H:i', strtotime($sub['submitted_at'])); ?></td>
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