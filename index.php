<?php
session_start();
require 'dbconnection.php';

try {
    // Fetch all blog posts, joining with the user table to get the author's username
    $sql = "SELECT p.id, p.title, p.content, p.created_at, u.username 
            FROM blogPost p 
            JOIN users u ON p.user_id = u.id 
            ORDER BY p.created_at DESC";
            
    $stmt = $pdo->query($sql);
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
// Error handling
} catch (PDOException $e) {
    $error = "Error fetching posts: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Home - Blog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>My Blog</h1>
        <nav>
            <?php if (isset($_SESSION['user_id'])): ?>
                <span>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</span>
                <a href="editor.php">Create New Post</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <h2>All Blog Posts</h2>
        
        <?php if (isset($error)): ?>
            <p class="error"><?php echo $error; ?></p>
        <?php elseif (empty($posts)): ?>
            <p>No blog posts yet. Be the first to create one!</p>
        <?php else: ?>
            <div class="blog-posts-container">
                <?php foreach ($posts as $index => $post): ?>
                    <article class="blog-post-summary <?php echo $index % 2 === 0 ? 'light' : 'dark'; ?>">
                        <h3>
                            <a href="viewpost.php?id=<?php echo $post['id']; ?>">
                                <?php echo htmlspecialchars($post['title']); ?>
                            </a>
                        </h3>
                        <p class="post-meta">
                            By <?php echo htmlspecialchars($post['username']); ?> 
                            on <?php echo date('F j, Y', strtotime($post['created_at'])); ?>
                        </p>
                        <p><?php echo htmlspecialchars(substr($post['content'], 0, 150)); ?>...</p>
                        <a href="viewpost.php?id=<?php echo $post['id']; ?>" class="read-more">Read More</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>