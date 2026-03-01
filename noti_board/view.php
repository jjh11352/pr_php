<link rel="stylesheet" href="style.css">

<?php
session_start();
require "db.php";

$id = $_GET["id"];

$stmt = $pdo->prepare("SELECT posts.*, users.username 
                       FROM posts 
                       JOIN users ON posts.user_id = users.id
                       WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();
?>

<?php include "header.php"; ?>

<h2><?= htmlspecialchars($post["title"]) ?></h2>
<p>작성자: <?= $post["username"] ?></p>
<p><?= nl2br(htmlspecialchars($post["content"])) ?></p>

<?php if(isset($_SESSION["user_id"]) && $_SESSION["user_id"] == $post["user_id"]): ?>
    <a href="edit.php?id=<?= $post["id"] ?>">수정</a>
    <a href="delete.php?id=<?= $post["id"] ?>">삭제</a>
<?php endif; ?>

<a href="index.php">목록</a>

<?php
$stmt = $pdo->prepare("
    SELECT comments.*, users.username
    FROM comments
    JOIN users ON comments.user_id = users.id
    WHERE comments.post_id = ?
    ORDER BY comments.id ASC
");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();
?>

<h3>댓글</h3>

<?php foreach($comments as $comment): ?>
    <p>
        <strong><?= $comment["username"] ?></strong> :
        <?= nl2br(htmlspecialchars($comment["content"])) ?>
    </p>
<?php endforeach; ?>

<?php if(isset($_SESSION["user_id"])): ?>
<form method="POST" action="comment_write.php">
    <input type="hidden" name="post_id" value="<?= $id ?>">
    <textarea name="content" required></textarea>
    <button>댓글 작성</button>
</form>
<?php else: ?>
<p>댓글을 작성하려면 로그인하세요.</p>
<?php endif; ?>

<?php include "footer.php"; ?>