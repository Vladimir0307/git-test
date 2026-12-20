<?php

//это функция
function f1(int $param = 11, int $newparam = 22) {
	
	//делаем вычисления
	$param = $param * $newparam;
	$index = 0;

	//возврат
	return $param;
}
