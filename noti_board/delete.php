<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    die("로그인 필요");
}

$id = $_GET["id"];

// 글 작성자 확인
$stmt = $pdo->prepare("SELECT user_id FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post || $post["user_id"] != $_SESSION["user_id"]) {
    die("삭제 권한 없음");
}

// 삭제 실행
$stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit;