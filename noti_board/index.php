<?php
session_start();
require "db.php";

$stmt = $pdo->query("SELECT posts.*, users.username 
                     FROM posts 
                     JOIN users ON posts.user_id = users.id
                     ORDER BY posts.id DESC");
$posts = $stmt->fetchAll();
?>

<?php include "header.php"; ?>

<h1>게시판</h1>

<?php if(isset($_SESSION["user_id"])): ?>
    <p>
        <?= $_SESSION["username"] ?>님 환영합니다
        <a href="logout.php">로그아웃</a>
        <a href="write.php">글쓰기</a>
    </p>
<?php else: ?>
    <p>
        <a href="login.php">로그인</a>
        <a href="register.php">회원가입</a>
    </p>
<?php endif; ?>

<hr>

<?php foreach($posts as $post): ?>
    <p>
        <a href="view.php?id=<?= $post["id"] ?>">
            <?= htmlspecialchars($post["title"]) ?>
        </a>
        (<?= htmlspecialchars($post["username"]) ?>)
    </p>
<?php endforeach; ?>

<?php include "footer.php"; ?>