<link rel="stylesheet" href="style.css">

<?php include "header.php"; ?>

<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->execute([$username, $password]);

    echo "회원가입 완료 <a href='login.php'>로그인</a>";
}
?>

<form method="POST">
    아이디: <input type="text" name="username"><br>
    비밀번호: <input type="password" name="password"><br>
    <button>회원가입</button>
</form>

<?php include "footer.php"; ?>