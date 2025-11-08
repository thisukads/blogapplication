<?php
session_start();
require 'dbconnection.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content)) {
        die("Title and content are required.");
    }

    try {
        $sql = "INSERT INTO blogpost (user_id, title, content) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $title, $content]);

        // Redirect to home page
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("Error creating post: " . $e->getMessage());
    }
}
?>