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

if ($video_id <= 0) {
    echo json_encode(["status" => "error", "message" => "Invalid data"]);
    exit();
}

$user_id = $_SESSION["user_id"];

// Check if already liked
$stmt = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND video_id = ?");
$stmt->bind_param("ii", $user_id, $video_id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Unlike
    $stmt->close();
    $stmt = $conn->prepare("DELETE FROM likes WHERE user_id = ? AND video_id = ?");
    $stmt->bind_param("ii", $user_id, $video_id);
    $stmt->execute();
    $action = "unliked";
} else {
    // Like
    $stmt->close();
    $stmt = $conn->prepare("INSERT INTO likes (user_id, video_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $video_id);
    $stmt->execute();
    $action = "liked";
}
$stmt->close();

// Get updated like count
$stmt = $conn->prepare("SELECT COUNT(*) as cnt FROM likes WHERE video_id = ?");
$stmt->bind_param("i", $video_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$like_count = $row["cnt"];
$stmt->close();

echo json_encode(["status" => "success", "action" => $action, "like_count" => $like_count]);
exit();
