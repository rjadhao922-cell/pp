
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Us</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
</head>
<body>
   <hr>
<h1 style="color:#ff5e00;"><center>Contact Us</center></h1>
<hr>
<div class="w-50 m-auto">
   <!-- <form action="https://api.web3forms.com/submit" method="POST"> -->

      <!-- Replace with your Access Key -->
      <!-- <input type="hidden" name="access_key" value="b3f872b0-195e-4fac-84a0-65e49831b0dc"> -->
  
   <form  method="post">
         <div class="form-group">
            <label for="">Username</label>
            <input type="text" name="cuser" id="" autocomplete="on" class="form-control" required>
         </div>
         <div class="form-group">
            <label for="">Email</label>
            <input type="email" name="cmail" id="" autocomplete="on" class="form-control"required>
         </div>
         <div class="form-group">
            <label for="">Phone No.</label>
            <input type="text" name="mobile" id="" autocomplete="on" class="form-control" required>
         </div>
         <div class="form-group">
            <label for="">Message</label>
               <textarea name="comment"  class="form-control" rows="3" required></textarea>
         </div>
         <input type="submit" class="btn btn-primary" name="submit" value="submit">
         <button type="bubbon" class="btn btn-orange" 
         style="background-color:#ff5e00;color:white;text-decoration: none;">
         <a href="http://localhost/p/login.php" >Home</a></button>

   </form>
</div>
<br>
<footer>
   <p class="p-3 bg-dark text-white">Contact On:    <br>  Email:bhumikagujar444@gmail.com   
     <br> Phone No:8208828249
   </p>
</footer>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> -->
</body>
</html>
<?php
error_reporting(0);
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
      $user=$_POST['cuser'];
      $mail=$_POST['cmail'];
      $mno=$_POST['mobile'];
      $com=$_POST['comment'];
         $query="INSERT INTO contact_us (cuser,cmail,mobile,comment)values('$user','$mail','$mno','$com')";

         mysqli_query($con,$query);
      //   header('location:login.php');
     echo" <script>
       alert('Your Query sended');
      
       </script>";
  }
?>