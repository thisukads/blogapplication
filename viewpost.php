<?php
session_start();
require 'dbconnection.php'; 

// Check if ID is correct
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$post_id = $_GET['id'];

try {
    // Fetch the single post and author
    $sql = "SELECT p.*, u.username 
            FROM blogPost p 
            JOIN users u ON p.user_id = u.id 
            WHERE p.id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$post_id]);
    $post = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$post) {
        // Error handling
        header("Location: index.php");
        exit;
    }

} catch (PDOException $e) {
    die("Error fetching post: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($post['title']); ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1><a href="index.php">My Blog</a></h1>
        <nav>
            <a href="index.php">Return to Home</a>
        </nav>
    </header>

    <main>
        <article class="blog-post-full">
            <h2><?php echo htmlspecialchars($post['title']); ?></h2>
            <p class="post-meta">
                By <?php echo htmlspecialchars($post['username']); ?> 
                on <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
            </p>
            
            <div class="post-content">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>

            <?php
            // Show Edit/Delete buttons ONLY if the logged-in user is the author
            if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $post['user_id']) {
                echo '<div class="post-controls">';
                echo '<a href="editor.php?edit_id=' . $post['id'] . '" class="btn-edit">Edit Post</a>';
                // Use a form for delete 
                echo '<form action="deletepost.php" method="POST" onsubmit="return confirm(\'Are you sure you want to delete this post?\');">';
                echo '<input type="hidden" name="post_id" value="' . $post['id'] . '">';
                echo '<button type="submit" class="btn-delete">Delete Post</button>';
                echo '</form>';
                echo '</div>';
            }
            ?>
        </article>
    </main>
</body>
</html>

