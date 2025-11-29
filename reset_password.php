<?php
require_once 'db.php';

$email = 'admin@example.com';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->execute([$hash, $email]);
    echo "Password updated successfully for $email\n";
} catch (PDOException $e) {
    echo "Database error: " . $e->getMessage() . "\n";
}
