<?php
session_start();
require_once "config.php";

// Fetch all videos (newest first)
$stmt = $conn->prepare("
    SELECT v.id, v.video_path, v.title, v.created_at, u.username
    FROM videos v
    JOIN users u ON v.user_id = u.id
    ORDER BY v.created_at DESC
");
$stmt->execute();
$result = $stmt->get_result();
$videos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MiniTikTok</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>MiniTikTok</h1>
        <nav>
            <?php if (isset($_SESSION["user_id"])): ?>
                <a href="upload.php">Upload</a>
                <a href="profile.php">Profile (<?= htmlspecialchars($_SESSION["username"], ENT_QUOTES) ?>)</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="feed">
        <?php foreach ($videos as $video): ?>
            <div class="video-card" data-video-id="<?= htmlspecialchars($video['id'], ENT_QUOTES) ?>">
                <video controls width="320" src="<?= htmlspecialchars($video['video_path'], ENT_QUOTES) ?>"></video>
                <h3><?= htmlspecialchars($video['title'] ?: 'Untitled', ENT_QUOTES) ?></h3>
                <p>By <?= htmlspecialchars($video['username'], ENT_QUOTES) ?> | <?= htmlspecialchars($video['created_at'], ENT_QUOTES) ?></p>
                <div class="actions">
                    <!-- Like button -->
                    <button class="like-btn" data-video-id="<?= htmlspecialchars($video['id'], ENT_QUOTES) ?>">
                        Like
                    </button>

                    <!-- Like count (initially we show 0; script will fetch actual count) -->
                    <span class="like-count" data-video-id="<?= htmlspecialchars($video['id'], ENT_QUOTES) ?>">
                        0
                    </span>
                </div>

                <div class="comments">
                    <div class="existing-comments" id="comments-<?= htmlspecialchars($video['id'], ENT_QUOTES) ?>"></div>

                    <?php if (isset($_SESSION["user_id"])): ?>
                        <textarea class="comment-input" data-video-id="<?= htmlspecialchars($video['id'], ENT_QUOTES) ?>" placeholder="Add a comment..."></textarea>
                        <button class="comment-submit" data-video-id="<?= htmlspecialchars($video['id'], ENT_QUOTES) ?>">Comment</button>
                    <?php else: ?>
                        <p><a href="login.php">Login</a> to comment.</p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </main>

    <script src="script.js"></script>
</body>
</html>
