<?php

function f1(int $param = 11, int $newparam = 22) {
	
	$param = $param * $newparam;
	
	return $param;
}