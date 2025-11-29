<?php
require_once '../db.php';
require_once '../auth.php';
requireRole('admin');

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $semesterId = $_POST['semester_id'] ?? '';

    if (!empty($name) && !empty($email) && !empty($password) && !empty($semesterId)) {
        try {
            $pdo->beginTransaction();

            // Create User
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'student')");
            $stmt->execute([$name, $email, $hashedPassword]);
            $userId = $pdo->lastInsertId();

            // Link to Semester
            $stmt = $pdo->prepare("INSERT INTO students (user_id, semester_id) VALUES (?, ?)");
            $stmt->execute([$userId, $semesterId]);

            $pdo->commit();
            $message = "Student created successfully!";
        } catch (PDOException $e) {
            $pdo->rollBack();
            $message = "Error: " . $e->getMessage();
        }
    }
}

$semesters = $pdo->query("SELECT s.*, c.course_name FROM semesters s JOIN courses c ON s.course_id = c.id ORDER BY c.course_name, s.semester_name")->fetchAll();
$students = $pdo->query("SELECT u.id, u.name, u.email, c.course_name, s.semester_name FROM users u JOIN students st ON u.id = st.user_id JOIN semesters s ON st.semester_id = s.id JOIN courses c ON s.course_id = c.id WHERE u.role = 'student' ORDER BY u.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Create Student - Admin</title>
    <link rel="stylesheet" href="../index.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="app-container">
        <?php include 'sidebar.php'; ?>

        <div class="main-content">
            <div class="container fade-in">
                <div class="card">
                    <h2><i class="fas fa-user-plus"></i> Create New Student</h2>
                    <?php if ($message): ?>
                        <div class="alert alert-success"><?php echo $message; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Assign Semester</label>
                            <select name="semester_id" class="form-control" required>
                                <option value="">-- Select Semester --</option>
                                <?php foreach ($semesters as $sem): ?>
                                    <option value="<?php echo $sem['id']; ?>">
                                        <?php echo htmlspecialchars($sem['course_name'] . ' - ' . $sem['semester_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create
                            Student</button>
                    </form>
                </div>

                <div class="card mt-4">
                    <h3><i class="fas fa-users"></i> Existing Students</h3>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course/Semester</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td><?php echo $student['id']; ?></td>
                                        <td><?php echo htmlspecialchars($student['name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['email']); ?></td>
                                        <td><?php echo htmlspecialchars($student['course_name'] . ' - ' . $student['semester_name']); ?>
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