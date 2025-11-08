<?php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $post_id = $_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    if (empty($title) || empty($content) || empty($post_id)) {
        die("Missing information.");
    }

    try {
        // Ensures a user can ONLY update a post if the post_id matches
        // AND the user_id matches their session ID. 
        $sql = "UPDATE blogpost SET title = ?, content = ? WHERE id = ? AND user_id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $content, $post_id, $user_id]);

        // Redirect to the post just edited
        header("Location: viewpost.php?id=" . $post_id);
        exit;
        
    } catch (PDOException $e) {
        die("Error updating post: " . $e->getMessage());
    }
}
?>