<?php 
require('connection.php');
session_start();
?>

<?php 
error_reporting(0);
$query="SELECT * FROM `course`";
$data=mysqli_query($con, $query);
// FOR TOTAL USER 
// $total=mysqli_num_rows($data);
// echo $total;

$total=mysqli_num_rows($data);
// echo $total;
if($total != 0)
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
    <title>COURSES</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css" 
    integrity="sha384-TX8t27EcRE3e/ihU7zmQxVncDAy5uIKz4rEkgIXeMed4M0jlfIDPvg6uqKI2xXr2"
     crossorigin="anonymous">

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="container">
<header>
    <h2>E-Courses</h2>
    <nav>
      <a href="login.php">HOME</a>
      <a href="course.php">COURSES</a>
      <a href="contact/contact.php">CONTACT</a>
      <!-- <a href="#">ABOUT</a> -->
    </nav>
<?php
 if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']=true)
 {
   echo"<div class='user'>
  $_SESSION[username]-<a href='logout.php'>LOGOUT</a>
  </div>";
  }
 else
 {//<button type='button' id=\"admin\"><a href=\"Admin Panel.php\">Admin</a></button>
  echo"
  <div class='sign-in-up'>
      <button type='button' onclick=\"popup('login-popup')\">LOGIN</button>
      <button type='button' onclick=\"popup('register-popup')\">REGISTER</button>
      
    
      </div>
  ";
}
?>
   </header>  
 <div class="popup-container" id="login-popup">
    <div class="popup">
      <form method="POST" action="login_register.php">
        <h2>
          <span>USER LOGIN</span>
          <button type="reset" onclick="popup('login-popup')">X</button>
        </h2>
        <input type="text" placeholder="E-mail or Username" name="email_username">
        <input type="password" placeholder="Password" name="password">
        <button type="submit" class="login-btn" name="login">LOGIN</button>
      </form>
    </div>
  </div>
<div class="popup-container" id="register-popup">
    <div class="register popup">
      <form method="POST" action="login_register.php">
        <h2>
          <span>USER REGISTER</span>
          <button type="reset" onclick="popup('register-popup')">X</button>
        </h2>
        <input type="text" placeholder="Full Name" name="fullname">
        <input type="text" placeholder="Username" name="username">
        <input type="email" placeholder="E-mail" name="email">
        <input type="password" placeholder="Password" name="password">
        <button type="submit" class="register-btn" name="register">REGISTER</button>
      </form>
    </div>
  </div>
       <!-- <?php
  if(isset($_SESSION['logged_in'])&& $_SESSION['logged_in']=true)
{
  echo"<h1 style='text-align:center;margin-top:200px;'>HEllo-$_SESSION[username]</h1>";
 }
?> -->

<div class="container">
<hr>
  <h1 class="heading" style="color:#ff5e00;">Courses</h1>
<hr>
  <div class="box-container">
  <?php 
  while($result=mysqli_fetch_assoc($data))
    {
  ?>
    <?php echo" <div class='box'>
          <img src='$result[thumb]'>
          <h3> $result[cname]</h3>
          <p>$result[cdesc]</p>
       <a href='html5.php?id=$result[vid]' class='btn'>Continue</a>
     
     </div>
     ";?>
<?php
    }
  }
  else
     {
         echo"No records found";
     }

?>
 </div>
</div>

<script>
    function popup(popup_name)
    {
      get_popup=document.getElementById(popup_name);
      if(get_popup.style.display=="flex")
      {
        get_popup.style.display="none";
      }
      else
      {
        get_popup.style.display="flex";
      }
    }
  </script>

   </body>
</html>