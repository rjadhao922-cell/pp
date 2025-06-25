<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Get Certificate</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

</head>
<body>
	
</body>
</html>
<?php
session_start();
include 'connection.php';
// error_reporting(0);
 
if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']=true)
{
$id=$_GET['id'];

$query="SELECT * FROM `course` where vid='$id'";
$data=mysqli_query($con, $query);

$result=mysqli_fetch_assoc($data);
$uid=$_GET['uid'];
$query1="SELECT * FROM `registered_user` where id='$uid'";
$data1=mysqli_query($con, $query1);

$result1=mysqli_fetch_assoc($data1);
echo"
<hr>
<h1 style='color:#ff5e00;'><center>Get Certificate</center></h1>
<hr>
<div class='w-50 m-auto'>
<form  method='post'>
         <div class='form-group'>
            <label >Username</label>
            <input type='text' name='user'  value='$result1[full_name]'
			autocomplete='on' class='form-control' required>
         </div>
		 <div class='form-group'>
            <label >Course Name</label>
            <input type='text' name='course_name' value='$result[cname]'
			 autocomplete='on' class='form-control' required>
         </div>
		 <div class='form-group'>
            <label >Email</label>
            <input type='text' name='email' value='$result1[email]'
			 autocomplete='on' class='form-control' required>
         </div>
		<br>
		<center> <input type='submit' class='btn btn-orange' 
			style='background-color:#ff5e00;color:white;'
			name='submit' value='Get Your Certificate'>
         <button type='bubbon' class='btn btn-orange' 
         style='background-color:#ff5e00;color:white;'>
         <a href='http://localhost/p/course.php' 
		 style='color:white;text-decoration: none;'>Home</a></button></center>
		 </div>
		 </div>
";
}
?>
<!-- <form><script src="https://checkout.razorpay.com/v1/payment-button.js" 
    data-payment_button_id="pl_Nvd8oyfBl848Q2" async> 
</script> </form>
<form> -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
</head>
<body>
    
</body>
</html>

 <?php
 if(isset($_SESSION['username'])){
	
	$image=imagecreatefromjpeg('certificate.jpg');
	$color=imagecolorallocate($image,19,21,22);
	imagettftext($image,50,0,450,350,$color,'AGENCYR.TTF',$result1['full_name']);
	imagettftext($image,30,0,450,480,$color,'AGENCYR.TTF',$result['cname']);
    
	$date=date('d M Y');
	imagettftext($image,20,0,200,560,$color,'AGENCYR.TTF',$date);
	$file=time();
	imagejpeg($image,'img/'.$file.'.jpg');
	imagedestroy($image);
	// echo" <script>
	// alert('Your Certificate Is Generated Successfully');
	// window.location.href='http://localhost/p/html5.php';
	// </script>";
	
}
?>
<?php
$con=mysqli_connect('localhost','root');
if($con)
{
 //echo"connect";
}
else{
 echo"not connect";
}
mysqli_select_db($con,'noob');
if(isset($_POST['submit']))
{
	$cuser=$_POST['user'];
	$cname=$_POST['course_name'];
	$email=$_POST['email'];
	
	   $query="INSERT INTO certificate (cuser,cemail,course_name)values('$cuser','$email','$cname')";

	   mysqli_query($con,$query);
	//   header('location:login.php');
   echo" <script>
	 alert('Process');
	  window.location.href='http://localhost/p/payment/pay.php';

	 </script>";
}

?>
