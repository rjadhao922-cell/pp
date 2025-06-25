<?php 
// include 'connection.php';
$con=mysqli_connect("localhost","root","","noob");
if(mysqli_connect_error()){
    echo"<script> alert('cannot connect');</script>";
    exit();
}
$id=$_GET['id'];
$query= "DELETE FROM `contact_us` WHERE con_id='$id'";
$data=mysqli_query($con,$query);
  if ($data) 
  {
   echo "<script>
              alert('Record Deleted Successfully ');
               window.location.href='display.php';
              </script>";
  }
  else
  {
   echo "<script>
              alert('Failed to Delete');
              window.location.href='display.php';
              </script>";
  }
  

?>