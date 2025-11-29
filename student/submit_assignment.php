<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('student');

$studentId = getCurrentUser();
$assignmentId = $_GET['id'] ?? '';
$message = '';

if (empty($assignmentId)) {
    header("Location: assignments.php");
    exit();
}

// Fetch Assignment Details
$assignment = $pdo->prepare("
    SELECT a.*, sub.subject_name 
    FROM assignments a 
    JOIN subjects sub ON a.subject_id = sub.id 
    WHERE a.id = ?
");
$assignment->execute([$assignmentId]);
$assignment = $assignment->fetch();

if (!$assignment) {
    die("Assignment not found.");
}

// Fetch Existing Submission
$submission = $pdo->prepare("SELECT * FROM submissions WHERE assignment_id = ? AND student_id = ?");
$submission->execute([$assignmentId, $studentId]);
$submission = $submission->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submissionText = $_POST['submission_text'] ?? '';

    // File Upload
    $filePath = $submission['file_path'] ?? null;
    if (isset($_FILES['submission_file']) && $_FILES['submission_file']['error'] == 0) {
        $uploadDir = '../uploads/';
        $fileName = time() . '_' . basename($_FILES['submission_file']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['submission_file']['tmp_name'], $targetPath)) {
            $filePath = $fileName;
        }
    }

    if ($submission) {
        // Update
        $stmt = $pdo->prepare("UPDATE submissions SET submission_text = ?, file_path = ?, submitted_at = CURRENT_TIMESTAMP, status = 'pending' WHERE id = ?");
        $stmt->execute([$submissionText, $filePath, $submission['id']]);
        $message = "Assignment updated successfully!";
    } else {
        // Create
        $stmt = $pdo->prepare("INSERT INTO submissions (assignment_id, student_id, submission_text, file_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$assignmentId, $studentId, $submissionText, $filePath]);
        $message = "Assignment submitted successfully!";
    }

    // Refresh submission data
    $submission = $pdo->prepare("SELECT * FROM submissions WHERE assignment_id = ? AND student_id = ?");
    $submission->execute([$assignmentId, $studentId]);
    $submission = $submission->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Submit Assignment - Student</title>
    <link rel="stylesheet" href="../index.css">
</head>

<body>
    <nav class="navbar">
        <div class="nav-brand">Student Dashboard</div>
        <div class="nav-links">
            <a href="assignments.php" class="nav-link">Back to Assignments</a>
        </div>
    </nav>

    <div class="container">
        <div class="card">
            <h2><?php echo htmlspecialchars($assignment['title']); ?></h2>
            <p style="color: var(--text-light); margin-bottom: 1rem;">
                Subject: <?php echo htmlspecialchars($assignment['subject_name']); ?> |
                Due: <?php echo date('M d, Y H:i', strtotime($assignment['due_date'])); ?>
            </p>

            <div
                style="background-color: #f9fafb; padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1.5rem;">
                <h4>Description:</h4>
                <p><?php echo nl2br(htmlspecialchars($assignment['description'])); ?></p>
                <?php if ($assignment['file_path']): ?>
                    <div style="margin-top: 0.5rem;">
                        <a href="../uploads/<?php echo $assignment['file_path']; ?>" target="_blank"
                            class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.75rem;">Download
                            Attachment</a>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($submission && $submission['status'] == 'approved'): ?>
                <div class="alert alert-success">
                    <strong>Approved!</strong> You cannot edit this submission anymore.
                </div>
                <div>
                    <h4>Your Submission:</h4>
                    <p><?php echo nl2br(htmlspecialchars($submission['submission_text'])); ?></p>
                    <?php if ($submission['file_path']): ?>
                        <a href="../uploads/<?php echo $submission['file_path']; ?>" target="_blank">View Attached File</a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <form method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label">Your Answer / Notes</label>
                        <textarea name="submission_text" class="form-control"
                            rows="6"><?php echo htmlspecialchars($submission['submission_text'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Attach File (Optional)</label>
                        <input type="file" name="submission_file" class="form-control">
                        <?php if (isset($submission['file_path']) && $submission['file_path']): ?>
                            <small style="color: var(--text-light);">Current file:
                                <?php echo $submission['file_path']; ?></small>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <?php echo $submission ? 'Update Submission' : 'Submit Assignment'; ?>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>