<link rel="stylesheet" href="style.css">

<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    die("로그인 필요");
}

$post_id = $_POST["post_id"];
$content = $_POST["content"];

$stmt = $pdo->prepare("
    INSERT INTO comments (post_id, user_id, content)
    VALUES (?, ?, ?)
");

$stmt->execute([
    $post_id,
    $_SESSION["user_id"],
    $content
]);

header("Location: view.php?id=" . $post_id);
exit;