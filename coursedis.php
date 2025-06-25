<?php 
require('connection.php');
session_start();
?>
<?php 
error_reporting(0);
$id=$_GET['id'];

$query="SELECT * FROM `course` where vid='$id'";
$data=mysqli_query($con, $query);

$result=mysqli_fetch_assoc($data);

    ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>COURSES</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js">

    </script>
   <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="container">
    <header>
        <h2>E-Courses</h2>
        <nav>
            <a href="login.php">HOME</a>
            <a href="course.php">COURSES</a>
            <!-- <a href="#">FQA</a> -->
            <a href="certificate/cd.php">CERTIFICATE</a>
        </nav>
        <?php
 if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']=true)
 {//   
   echo"<div class='user'>
$_SESSION[username]-<a href='logout.php'>LOGOUT</a>
  </div>";
  }
 else
 {
  echo"
  <div class='sign-in-up'>
      <button type='button' onclick=\"popup('login-popup')\">LOGIN</button>
      <button type='button' onclick=\"popup('register-popup')\">REGISTER</button>
      <button type='button' id=\"admin\"><a href=\"Admin Panel.php\">Admin</a></button>
    
      </div> ";
   
 
}
?>
    </header>
    
    <?php
  if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']=true)

    echo"<div class='container'>

    <div class='box-container'>

        <div class='box'>
            <img src='$result[thumb]'>
            <h3>$result[cname]</h3>
            <p>$result[cdesc]</p>
            
        </div>
        <div class='box'>
            <button class='b1'>Introduction</button>
            <div class='div1'>
                <video  controls src='$result[video1]' width='500px' ></video>
            </div>
            <div class='div2'>
            <video  controls src='$result[video2]' width='500px'></video>
        </div>
        <div class='div3'>
                    <video  controls src='$result[video3]' width='500px'></video>
                </div>
                <div class='div4'>
                <video  controls src='$result[video4]' width='500px'></video>
            </div>
                
                <button class='b2'>Next</button>
                <button class='b3'>Next</button>
                <button class='b4'>Next</button>
                
        </div>
        </div>
     ";

?>
    
    <script>
        $(document).ready(function () {
               $('.div1').show();
               $('.div2').toggle();
                 $('.div3').toggle();
                 $('.div4').toggle();
            $('.b1').click(function () {
                $('.div1').toggle(1000);
            });
           $('.b2').click(function () {
                $('.div2').toggle(1000);
            });
           $('.b3').click(function () {
                $('.div3').toggle(1000);
            });
            $('.b4').click(function () {
                $('.div4').toggle(1000);
            });
        });
  </script>
 

</body>

</html>