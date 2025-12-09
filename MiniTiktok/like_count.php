<?php
require "config.php";

$video_id = intval($_GET["video_id"]);

$stmt = $conn->prepare("SELECT COUNT(*) FROM likes WHERE video_id = ?");
$stmt->bind_param("i", $video_id);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();

echo json_encode(["likes" => $count]);
