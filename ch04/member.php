<?php

class Member{
	public $m;
	public $m1 = "멤버 변수";

	public function __construct(){
		$this ->m = "지역 변수";
		echo "{$this->m}<br/>";
	}
}


$member = new Member();
echo "초기화하지 않은 멤버 변수 : {$member->m}<br/>";
echo "초기화한 변수 : {$member->m1}<br/>";

?>



/*

private -> 동일한 클래스
protected -> 동일한 패키지 + 하위 클래스 
public -> protected + 외부 패키지


static -> 변수와 메소드 선언시 사용 So new를 사용할 필요가 없다. 바로 접근, 호출 가능
final 



*/