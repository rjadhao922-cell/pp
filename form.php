<?php
require("connection.php");
?>

<html>
<head>
<title>HTML_NEW</title>
<meta charset="utf-8" name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
<link rel="stylesheet" type="text/css" href="mycss.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
</head>
<body>
<div class="login-form" >
    <h2>MEMBER LOGIN</h2>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']) ?>">
        <div class="input-field">
            <i class="bi bi-person-circle"></i>
            <input type="text" placeholder="Username" name="AdminName">
        </div>
        <div class="input-field">
            <i class="bi bi-shield-lock"></i>
            <input type="password" placeholder="Password" name="AdminPass">
        </div>
        
       <button type="submit" name="sn">Sign In</button>

        <div class="extra">
            <a href="login.php">Home</a>
            <!-- <a href="#">Create an Account</a> -->
        </div>
</form>
</div>

<?php
 
 function input_filter($data)
  {
   $data=trim($data);
   $data=stripslashes($data);
   $data=htmlspecialchars($data);
   return $data;
  }

if(isset($_POST['sn']))
 {
 $an=input_filter($_POST['AdminName']);
 $ap=input_filter($_POST['AdminPass']);
 
 $an=mysqli_real_escape_string($con,$an);
 $ap=mysqli_real_escape_string($con,$ap);
 
 $query="SELECT * FROM `Admin_Login` WHERE `Admin_Name`=? AND `Admin_Password`=?";
 
 if($stmt=mysqli_prepare($con,$query))
  {
  mysqli_stmt_bind_param($stmt,"ss",$an,$ap);
  mysqli_stmt_execute($stmt);
  mysqli_stmt_store_result($stmt);
   if(mysqli_stmt_num_rows($stmt)==1)
       {
      session_start();
      $_SESSION['AdminLoginID']=$an;
      header("location: Admin Panel.php");
       }
    else
       {
      echo "<script>alert('Invalid Admin Name or Password');</script>";  
       }
    mysqli_stmt_close($stmt);
  }
  else
  {
   echo "<script>alert('SQL query cannot be prepared');</script>"; 
   
  }
 }

?>

</body>
</html>