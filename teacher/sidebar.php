<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
    <div class="sidebar-brand">
        <i class="fas fa-chalkboard"></i> Teacher Portal
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="sidebar-link <?php echo $currentPage == 'dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-chart-bar"></i> Dashboard
        </a>
        <a href="my_subjects.php" class="sidebar-link <?php echo $currentPage == 'my_subjects.php' ? 'active' : ''; ?>">
            <i class="fas fa-book-open"></i> My Subjects
        </a>
        <a href="create_assignment.php"
            class="sidebar-link <?php echo $currentPage == 'create_assignment.php' ? 'active' : ''; ?>">
            <i class="fas fa-plus-circle"></i> Create Assignment
        </a>
        <a href="submissions.php" class="sidebar-link <?php echo $currentPage == 'submissions.php' ? 'active' : ''; ?>">
            <i class="fas fa-file-alt"></i> Submissions
        </a>
    </nav>
    <div class="sidebar-footer">
        <a href="../logout.php" class="sidebar-link" style="color: var(--accent-color);">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>