<link rel="stylesheet" href="style.css">

<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    die("로그인 필요");
}

$id = $_GET["id"];

// 글 가져오기
$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post || $post["user_id"] != $_SESSION["user_id"]) {
    die("수정 권한 없음");
}

// 수정 처리
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("UPDATE posts SET title=?, content=? WHERE id=?");
    $stmt->execute([
        $_POST["title"],
        $_POST["content"],
        $id
    ]);
    header("Location: view.php?id=" . $id);
    exit;
}
?>

<?php include "header.php"; ?>

<form method="POST">
    제목: <input type="text" name="title" value="<?= htmlspecialchars($post["title"]) ?>"><br>
    내용:<br>
    <textarea name="content"><?= htmlspecialchars($post["content"]) ?></textarea><br>
    <button>수정</button>
</form>

<?php include "footer.php"; ?>