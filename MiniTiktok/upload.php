<?php
session_start();
require_once "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_FILES["video"]) && $_FILES["video"]["error"] === UPLOAD_ERR_OK) {
        $fileTmp  = $_FILES["video"]["tmp_name"];
        $fileName = basename($_FILES["video"]["name"]);
        $fileSize = $_FILES["video"]["size"];
        $fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        $allowed = ["mp4", "webm", "ogg"];
        if (!in_array($fileExt, $allowed)) {
            $error = "Invalid file type. Only mp4, webm, ogg allowed.";
        } elseif ($fileSize > 50 * 1024 * 1024) {
            $error = "File too large. Max 50MB allowed.";
        } else {
            $newName = uniqid("vid_", true) . "." . $fileExt;
            $destination = "videos/" . $newName;
            if (!move_uploaded_file($fileTmp, $destination)) {
                $error = "Failed to move uploaded file.";
            } else {
                // Insert video record
                $title = trim($_POST["title"]);
                $stmt = $conn->prepare("INSERT INTO videos (user_id, video_path, title) VALUES (?, ?, ?)");
                $stmt->bind_param("iss", $_SESSION["user_id"], $destination, $title);
                if ($stmt->execute()) {
                    header("Location: index.php");
                    exit();
                } else {
                    $error = "Database error: could not save video.";
                }
                $stmt->close();
            }
        }
    } else {
        $error = "Please select a video file.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Video - MiniTikTok</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="form-container">
        <h2>Upload Video</h2>
        <?php if (!empty($error)): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>
        <form method="post" action="" enctype="multipart/form-data">
            <label>Title (optional)</label>
            <input type="text" name="title" placeholder="Video title">
            <label>Select video (mp4/webm/ogg, max 50MB)</label>
            <input type="file" name="video" accept="video/*" required>
            <button type="submit">Upload</button>
        </form>
    </div>
    <script src="script.js"></script>
</body>
</html>
