<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-university"></i> Admin Portal
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="sidebar-link <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-line"></i> Dashboard
        </a>
        <a href="analytics.php" class="sidebar-link <?php echo $currentPage == 'analytics.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-pie"></i> Analytics
        </a>
        <a href="add_course.php" class="sidebar-link <?php echo $currentPage == 'add_course.php' ? 'active' : ''; ?>">
            <i class="fas fa-graduation-cap"></i> Courses
        </a>
        <a href="add_semester.php"
            class="sidebar-link <?php echo $currentPage == 'add_semester.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-alt"></i> Semesters
        </a>
        <a href="add_subject.php" class="sidebar-link <?php echo $currentPage == 'add_subject.php' ? 'active' : ''; ?>">
            <i class="fas fa-book"></i> Subjects
        </a>
        <a href="create_teacher.php"
            class="sidebar-link <?php echo $currentPage == 'create_teacher.php' ? 'active' : ''; ?>">
            <i class="fas fa-chalkboard-teacher"></i> Teachers
        </a>
        <a href="create_student.php"
            class="sidebar-link <?php echo $currentPage == 'create_student.php' ? 'active' : ''; ?>">
            <i class="fas fa-user-graduate"></i> Students
        </a>
        <a href="assign_subject.php"
            class="sidebar-link <?php echo $currentPage == 'assign_subject.php' ? 'active' : ''; ?>">
            <i class="fas fa-link"></i> Assign Subjects
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="../logout.php" class="sidebar-link" style="color: var(--accent-color);">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>