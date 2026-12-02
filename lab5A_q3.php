<?php 

function calculateArea($lenght, $width) {
	$area = $lenght * $width;
	return $area;
}

$result = calculateArea(100,50);

echo "The area of rectangle with a 100 of 4 and 50 is " . $result;

?>