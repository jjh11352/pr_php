<link rel="stylesheet" href="style.css">

<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    die("로그인 필요");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->execute([
        $_SESSION["user_id"],
        $_POST["title"],
        $_POST["content"]
    ]);
    header("Location: index.php");
}
?>
<?php include "header.php"; ?>

<form method="POST">
    제목: <input type="text" name="title"><br>
    내용:<br>
    <textarea name="content"></textarea><br>
    <button>작성</button>
</form>


<?php include "footer.php"; ?>