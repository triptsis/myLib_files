<?php
session_start();
$captcha_string='ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890abcdefghijklmnopqrstuvwxyz';
$captcha_string=substr(str_shuffle($captcha_string),0,6);
$_SESSION['target']=$captcha_string;
//image
$font_size=15;
$width=100;
$height=50;
$image=imagecreate($width, $height);
$bg_color=imagecolorallocate($image, 0, 0, 0);
$text_color=imagecolorallocate($image, 255, 255, 255);
imagestring($image, 10, 15, 15,   $captcha_string, $text_color); 
//imagettftext($image, $font_size, rand(-15,15), 10, 30, $text_color, $captcha_string);
//add lines
$line_color=imagecolorallocate($image, 150, 150, 150);
for($i=0;$i<7;$i++) {
	$xStart=rand(0,$width);
	$xEnd=rand(0,$width);
	$yStart=rand(0,$height);
	$yEnd=rand(0,$height);
	imageline($image, $xStart, $yStart, $xEnd, $yEnd, $line_color);
}
header('Content-type:image/png');
imagepng($image);
?>  