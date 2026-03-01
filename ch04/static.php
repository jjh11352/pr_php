<?php

class StaticTest{

	public static $my_dream = "static으로 선언된 변수 <br/>";
	public static function mydream(){
		$my_dream = "static으로 선언된 메소드 <br/>";
		echo $my_dream;
	}

}


echo StaticTest::$my_dream;
StaticTest::mydream();

?>