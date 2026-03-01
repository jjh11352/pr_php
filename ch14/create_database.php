<?php
$mysql_host = "localhost";
$mysql_user = "root";
$mysql_password = "1234";

$conn = mysqli_connect($mysql_host,$mysql_user,$mysql_password);

if(!$conn){
	die("연결 실패: ". mysqli_connect_error());
}

$sql = " CREATE DATABASE project";

if(mysqli_query($conn,$sql)){
	echo "데이터 베이스 생성 완료.";
}else{	
	echo "생성 실패 : ".mysqli_error($conn);
}

mysqli_close($conn);

?>