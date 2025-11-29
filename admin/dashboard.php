<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

// Fetch counts for dashboard
$studentCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();
$teacherCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'teacher'")->fetchColumn();
$courseCount = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$subjectCount = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Assignment System</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="flex justify-between items-center mb-4">
                    <div>
                        <h1>Institution Overview</h1>
                        <p style="color: var(--text-light);">Manage academic structure, users, and system settings.</p>
                    </div>
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="create_student.php" class="btn btn-secondary"><i class="fas fa-plus"></i> Student</a>
                        <a href="create_teacher.php" class="btn btn-primary"><i class="fas fa-plus"></i> Teacher</a>
                    </div>
                </div>

                <div class="dashboard-grid">
                    <div class="stat-card delay-100">
                        <div class="stat-value"><?php echo $studentCount; ?></div>
                        <div class="stat-label">Total Students</div>
                    </div>
                    <div class="stat-card delay-200">
                        <div class="stat-value"><?php echo $teacherCount; ?></div>
                        <div class="stat-label">Total Teachers</div>
                    </div>
                    <div class="stat-card delay-300">
                        <div class="stat-value" style="color: var(--secondary-color);"><?php echo $courseCount; ?></div>
                        <div class="stat-label">Active Courses</div>
                    </div>
                    <div class="stat-card delay-300">
                        <div class="stat-value" style="color: var(--accent-color);"><?php echo $subjectCount; ?></div>
                        <div class="stat-label">Total Subjects</div>
                    </div>
                </div>

                <div class="card mt-4 fade-in delay-300">
                    <h3>Quick Actions</h3>
                    <p style="color: var(--text-light); margin-bottom: 1.5rem;">Manage curriculum and assignments</p>

                    <div class="dashboard-grid"
                        style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-top: 0;">
                        <a href="add_course.php" class="btn btn-secondary" style="justify-content: flex-start;">
                            <i class="fas fa-graduation-cap"></i> Manage Courses
                        </a>
                        <a href="add_semester.php" class="btn btn-secondary" style="justify-content: flex-start;">
                            <i class="fas fa-calendar-alt"></i> Manage Semesters
                        </a>
                        <a href="add_subject.php" class="btn btn-secondary" style="justify-content: flex-start;">
                            <i class="fas fa-book"></i> Manage Subjects
                        </a>
                        <a href="assign_subject.php" class="btn btn-secondary" style="justify-content: flex-start;">
                            <i class="fas fa-link"></i> Assign Subjects
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>