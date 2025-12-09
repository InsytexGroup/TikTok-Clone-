<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch user info
$stmt = $conn->prepare("SELECT username, email, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($username, $email, $joined_at);
$stmt->fetch();
$stmt->close();

// Fetch user videos
$stmt = $conn->prepare("SELECT id, video_path, title, created_at FROM videos WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$videos = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Count likes given by user (optional)
// ...
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - <?= htmlspecialchars($username) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>MiniTikTok</h1>
        <nav>
            <a href="index.php">Home</a>
            <a href="upload.php">Upload</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="profile">
        <h2>Profile: <?= htmlspecialchars($username) ?></h2>
        <p>Email: <?= htmlspecialchars($email) ?></p>
        <p>Joined at: <?= $joined_at ?></p>

        <h3>Your Videos</h3>
        <?php if (!empty($videos)): ?>
            <?php foreach ($videos as $v): ?>
                <div class="video-card">
                    <video controls width="320" src="<?= htmlspecialchars($v["video_path"]) ?>"></video>
                    <h4><?= htmlspecialchars($v["title"] ?: "Untitled") ?></h4>
                    <p>Uploaded at: <?= $v["created_at"] ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>You haven't uploaded any videos yet.</p>
        <?php endif; ?>
    </main>
    <script src="script.js"></script>
</body>
</html>
