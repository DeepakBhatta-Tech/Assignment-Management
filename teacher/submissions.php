<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('teacher');

$teacherId = getCurrentUser();
$message = '';

// Handle Status Updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submission_id'], $_POST['status'])) {
    $submissionId = $_POST['submission_id'];
    $status = $_POST['status'];

    // Verify ownership
    $check = $pdo->prepare("
        SELECT s.id FROM submissions s 
        JOIN assignments a ON s.assignment_id = a.id 
        WHERE s.id = ? AND a.teacher_id = ?
    ");
    $check->execute([$submissionId, $teacherId]);

    if ($check->rowCount() > 0) {
        $update = $pdo->prepare("UPDATE submissions SET status = ? WHERE id = ?");
        $update->execute([$status, $submissionId]);
        $message = "Submission status updated to " . ucfirst($status);
    }
}

$submissions = $pdo->prepare("
    SELECT s.id, s.submission_text, s.file_path, s.status, s.submitted_at, 
           u.name as student_name, a.title as assignment_title, sub.subject_name
    FROM submissions s
    JOIN users u ON s.student_id = u.id
    JOIN assignments a ON s.assignment_id = a.id
    JOIN subjects sub ON a.subject_id = sub.id
    WHERE a.teacher_id = ?
    ORDER BY s.submitted_at DESC
");
$submissions->execute([$teacherId]);
$submissions = $submissions->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Submissions - Teacher</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="card">
                    <h2><i class="fas fa-file-alt"></i> Student Submissions</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Student</th>
                                    <th>Assignment</th>
                                    <th>Subject</th>
                                    <th>Submission</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($submissions as $sub): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($sub['student_name']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['assignment_title']); ?></td>
                                        <td><?php echo htmlspecialchars($sub['subject_name']); ?></td>
                                        <td>
                                            <?php if ($sub['file_path']): ?>
                                                <a href="../uploads/<?php echo $sub['file_path']; ?>" target="_blank">
                                                    <i class="fas fa-file-download"></i> View File
                                                </a>
                                            <?php else: ?>
                                                <?php echo htmlspecialchars(substr($sub['submission_text'], 0, 50)) . '...'; ?>
                                            <?php endif; ?>
                                        </td>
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
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="submission_id" value="<?php echo $sub['id']; ?>">
                                                <?php if ($sub['status'] !== 'approved'): ?>
                                                    <button type="submit" name="status" value="approved"
                                                        class="btn btn-secondary"
                                                        style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                                        <i class="fas fa-check"></i> Approve
                                                    </button>
                                                <?php endif; ?>
                                                <?php if ($sub['status'] !== 'rejected'): ?>
                                                    <button type="submit" name="status" value="rejected" class="btn btn-danger"
                                                        style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">
                                                        <i class="fas fa-times"></i> Reject
                                                    </button>
                                                <?php endif; ?>
                                            </form>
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