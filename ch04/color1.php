<?php

$color = "red";
function echoColor(){
	global $color; /// 이것 없이 하면 오류 ! 
	echo $color;
}
echoColor();


?>