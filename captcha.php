<?php

/* #######################################################################

Simple and easy for modification, HTML Contact Form with PHP script for email and SMS alerts. When someone will complete your contact form you will get SMS and Email notification.
 You just have to type your Email and account information on www.2-waysms.com and upload files on server.

 #	License: GPL 2.0, @see http://www.gnu.org/licenses/gpl-2.0.html
*/ #######################################################################

#######################################################################
#				PHP Simple Captcha Script
#	Script Url: http://toolspot.org/php-simple-captcha.php
#	Author: Sunny Verma
#	License: GPL 2.0, @see http://www.gnu.org/licenses/gpl-2.0.html
########################################################################
session_start();
$code=rand(1000,9999);
$_SESSION["code"]=$code;
$im = imagecreatetruecolor(50, 24);
$bg = imagecolorallocate($im, 235, 244, 251);
$fg = imagecolorallocate($im, 0, 0, 0);
imagefill($im, 0, 0, $bg);
imagestring($im, 5, 5, 5,  $code, $fg);
header("Cache-Control: no-cache, must-revalidate");
header('Content-type: image/png');
imagepng($im);
imagedestroy($im);
?>