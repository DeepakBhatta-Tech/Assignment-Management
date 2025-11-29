<?php
require_once 'db.php';

$email = 'admin@example.com';
$password = 'admin123';

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        echo "User found: " . $user['email'] . "\n";
        if (password_verify($password, $user['password'])) {
            echo "Password verification: SUCCESS\n";
        } else {
            echo "Password verification: FAILED\n";
            echo "Stored hash: " . $user['password'] . "\n";
            echo "New hash for 'admin123': " . password_hash($password, PASSWORD_DEFAULT) . "\n";
        }
    } else {
        echo "User not found.\n";
    }
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
