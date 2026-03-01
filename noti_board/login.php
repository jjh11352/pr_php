<link rel="stylesheet" href="style.css">

<?php include "header.php"; ?>

<?php
session_start();
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["username"] = $user["username"];
        header("Location: index.php");
        exit;
    } else {
        echo "로그인 실패";
    }
}
?>

<form method="POST">
    아이디: <input type="text" name="username"><br>
    비밀번호: <input type="password" name="password"><br>
    <button>로그인</button>
</form>

<?php include "footer.php"; ?>