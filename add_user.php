<?php
include 'db.php'; // Your PDO connection file

try {
    $username = 'Ogbudu_Okereke';
    $plain_password = 'okereke123';
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $hashed_password]);

    echo "User 'Ogbudu_Okereke' added successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>