<?php
session_start();
require_once "config.php";
header("Content-Type: application/json");

if (!isset($_SESSION["user_id"])) {
    echo json_encode(["status" => "error", "message" => "Not logged in"]);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$video_id = intval($data["video_id"] ?? 0);
$comment = trim($data["comment"] ?? "");

if ($video_id <= 0 || empty($comment)) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit();
}

// Insert comment
$stmt = $conn->prepare("INSERT INTO comments (user_id, video_id, comment) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $_SESSION["user_id"], $video_id, $comment);
if (!$stmt->execute()) {
    echo json_encode(["status" => "error", "message" => "Database error"]);
    exit();
}
$stmt->close();

// Fetch latest comments for this video
$stmt = $conn->prepare("
    SELECT c.comment, u.username, c.created_at 
    FROM comments c 
    JOIN users u ON c.user_id = u.id 
    WHERE c.video_id = ? 
    ORDER BY c.created_at ASC
");
$stmt->bind_param("i", $video_id);
$stmt->execute();
$result = $stmt->get_result();

$comments = [];
while ($row = $result->fetch_assoc()) {
    $comments[] = $row;
}
$stmt->close();

echo json_encode(["status" => "success", "comments" => $comments]);
exit();
