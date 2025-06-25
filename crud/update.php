<?php include 'connection.php';
error_reporting(0);

$id=$_GET['id'];

$query="SELECT * FROM `registered_user` where id='$id'";
$data=mysqli_query($con, $query);

// $total=mysqli_num_rows($data);
$result=mysqli_fetch_assoc($data);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>UPDATE</title>
  <link rel="stylesheet" href="style.css">

</head>
<body>

  <div class="popup-container" id="update-popup">
    <div class="update popup">
      <form method="POST" action="#">
        <h2>
          <span>UPDATE USER DETAILS</span>
          <button type="button"><a href="display.php">X</a></button>

        </h2>
        <input type="text" placeholder="Full Name" name="fullname" value="<?php echo $result['full_name'];?>">
        <input type="text" placeholder="Username" name="username" value="<?php echo $result['username'];?>">
        <input type="email" placeholder="E-mail" name="email" value="<?php echo $result['email'];?>">
        <!-- <input type="password" placeholder="Password" name="password"> -->
        <button type="submit" class="update-btn" name="update">Update</button>

      </form>
    </div>
  </div>

</body>
</html>
<?php
if (isset($_POST['update'])) 
{
  $fname=$_POST['fullname'];
   $uname=$_POST['username'];
    $em=$_POST['email'];
    // $password=password_hash($_POST['password'],PASSWORD_BCRYPT) ;
    
 
  $query= "UPDATE `registered_user` SET `full_name`='$fname',`username`='$uname',`email`='$em'   WHERE id='$id'";

  $data=mysqli_query($con,$query);
  if ($data) 
  {
   echo "<script>
              alert('Record Update Successfully ');
               window.location.href='display.php';
              </script>";
  }
  else
  {
   echo "<script>
              alert('Failed to update');
              window.location.href='display.php';
              </script>";
  }
  
}


?>