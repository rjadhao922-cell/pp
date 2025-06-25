<?php 
require('connection.php');
session_start();
?>
<?php 
if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']=true)
{
// error_reporting(0);
$id=$_GET['id'];

$query="SELECT * FROM `course` where vid='$id'";
$data=mysqli_query($con, $query);
$result=mysqli_fetch_assoc($data);
//
$query1="SELECT * FROM `registered_user`";
$data1=mysqli_query($con, $query1);
$result1=mysqli_fetch_assoc($data1);
}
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
            <a href="faq.php">FQA</a>
            <!-- <a href="certificate/cd.php">CERTIFICATE</a> -->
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
       echo"
           <script>
            alert('Plz login');
            window.location.href = 'course.php';
        </script>";
 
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
            <a href='certificate/cd.php?id=$result[vid]&&uid=$result1[id]' class='btn'>Get Certificate</a>
           
        </div>
        <div class='box'>
        <button class='b1' style='color:#ff5e00;font-size:30px;border-radius:7px;background-color:yellow'>Tutorials</button>
        <br> <br>
            <button class='b1' >Introduction</button>
            <div class='div1'>
                <video  controls src='$result[video1]' width='500px' ></video>
            </div>
            <button class='b2'>Lesson 1</button>
            <div class='div2'>
            <video  controls src='$result[video2]' width='500px'></video>
        </div>
        <button class='b3'>Lesson 2</button>
        <div class='div3'>
                    <video  controls src='$result[video3]' width='500px'></video>
                </div>
                <button class='b4'>Lesson 3</button>
                <div class='div4'>
                <video  controls src='$result[video4]' width='500px'></video>
            </div>
                
               
              
               
                
        </div>
        </div>
     ";

?>
    
    

</body>

</html>