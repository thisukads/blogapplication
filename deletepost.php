<?php
ob_start();
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_id = isset($_POST['post_id']) ? trim($_POST['post_id']) : '';
    $user_id = $_SESSION['user_id'];

    if ($post_id === '') {
        die("Missing post ID.");
    }

    // Ensure numeric ID 
    if (!ctype_digit($post_id)) {
        die("Invalid post ID.");
    }

    try {
        $sql = "DELETE FROM blogpost WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$post_id, $user_id]);

        // Check if a row was actually deleted
        if ($stmt->rowCount() === 0) {
            // No row deleted: either post doesn't exist or doesn't belong to this user
            die("Delete failed. Post not found or you are not authorized to delete this post.");
        }

        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        die("Error deleting post: " . $e->getMessage());
    }
}
?>