<?php
header('content-type:image/jpeg');
$font="BRUSHSCI.TTF";
$image=imagecreatefromjpeg("Certificate.jpg");
$color=imagecolorallocate($image,19,21,22);
$name="Aman";
imagettftext($image,50,0,430,350,$color,$font,$name);
$date="6th April 2024";
imagettftext($image,20,0,210,565,$color,"AGENCYR.TTF",$date);
imagejpeg($image,"img/aman1.jpg");
imagedestroy($image);
?>