<?php
include_once('./PHPMailer/PHPMailerAutoload.php');

function mailer($fname,$fmail,$to, $subject, $content){
	$mail = new PHPMailer();
	$mail->IsSMTP();


}


?>