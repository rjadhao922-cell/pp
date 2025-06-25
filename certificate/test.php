<?php
require('fpdf.php');
$pdf=new FPDF();
$pdf->AddPage();
$pdf->Image("certificate.jpg",0,0,200,150);
$pdf->OutPut("aman.pdf","F");
 
    	include('smtp/PHPMailerAutoload.php');
	$mail=new PHPMailer();
	$mail->isSMTP();
	$mail->Host='smtp.gmail.com';
	$mail->Port=587;
	$mail->SMTPSecure="tls";
	$mail->SMTPAuth=true;
	$mail->Username="amanshrivastav2010@gmail.com";
	$mail->Password="xwrw tjro cuvt xffk";
	$mail->setFrom("amanshrivastav2010@gmail.com");
	$mail->addAddress("amanshrivastav83818@gmail.com");
	$mail->isHTML(true);
	$mail->Subjet="Certificate Generated";
	$mail->Body="Certificate Generated";
	$mail->addAttachment("img/1711961378.pdf");
	$mail->SMTPOptions=array("ssl"=>array(
		"verify_peer"=>false,
		"verify_peer_name"=>false,
		"allow_self_signed"=>false,
	));
	if($mail->send()){
		echo "Send";
	}
	else{
		echo $mail->ErrorInfo;
	}

	
?>

<?php
if(isset($_POST['name'])){
	$font="BRUSHSCI.TTF";
	$image=imagecreatefromjpeg("certificate.jpg");
	$color=imagecolorallocate($image,19,21,22);
	imagettftext($image,50,0,365,420,$color,$font,$_POST['name']);
	$date="6th april 2024";
	imagettftext($image,20,0,450,595,$color,"AGENCYR.TTF",$date);
	$file=time();
	$file_path="img/".$file.".jpg";
	$file_path_pdf="img/".$file.".pdf";
	imagejpeg($image,$file_path);
	imagedestroy($image);

	require('fpdf.php');
	$pdf=new FPDF();
	$pdf->AddPage();
	$pdf->Image($file_path,0,0,210,150);
	$pdf->Output($file_path_pdf,"F");

 }
?>
<form action="">
	<input type="text" name="name"><br>
	<!-- <input type="email" name="email" id="" placeholder=email><br> -->
	<input type="submit" value="submit">
</form>
 