<?php
session_start();
require('connection.php');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($email,$v_code)
{
  require("PHPMailer\PHPMailer.php");
  require("PHPMailer\SMTP.php");
  require("PHPMailer\Exception.php");

  $mail = new PHPMailer(true);
  try {
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'amanshrivastav2010@gmail.com';                     //SMTP username
    $mail->Password   = 'xwrw tjro cuvt xffk';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('amanshrivastav2010@gmail.com', 'MEDIGURU');
    $mail->addAddress($email);     
    
  
    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Email Verification ';
    $mail->Body    = "Thanks for registration!
    Click the link below to verify the email address
    <a href='http://localhost/m/verify.php?email=$email&v_code=$v_code'>VERIFY</a>";
   
    $mail->send();
    return true;
   }
    catch (Exception $e) 
    {
    return false;
   }
  
}
  
#for login
if(isset($_POST['login']))
{
  $query="SELECT * FROM `registered_user` WHERE `email`='$_POST[email_username]' OR `username`='$_POST[email_username]'";
  $result=mysqli_query($conn,$query);
  if($result)
  {
    if(mysqli_num_rows($result)==1)
    {
        $result_fetch=mysqli_fetch_assoc($result);
        if($result_fetch['is_verified']==1){
        if(password_verify($_POST['password'],$result_fetch['password']))
        {
          //if password matched 
          $_SESSION['logged_in']=true;
          $_SESSION['username']=$result_fetch['username'];
          header("location:home.php");
         
        }
        else
        {
           //if incorrect password
           echo"
           <script>
            alert('Incorrect Password');
            window.location.href='home.php';
            </script>";
        }}
        else
        {
          echo"
          <script>
           alert('Email Not Verified ');
             window.location.href='home.php';
           </script>";
        }
    }
    else
    {
      echo"
      <script>
       alert('Email or Username Not Registered');
       window.location.href='home.php';
       </script>";
    }   
  }
  else
  {
    echo"
    <script>
     alert('Cannot run');
     window.location.href='home.php';
     </script>";
    
  }
}
$user_id=mt_rand(00000,99999);
#for registration
if(isset($_POST['register']))
{
    $user_exist_query="SELECT * FROM `registered_user` WHERE `username`='$_POST[username]' OR `email`='$_POST[email]'";
    $result=mysqli_query($conn,$user_exist_query);
     if($result)
     {
       
          if(mysqli_num_rows($result)>0)//it will be executed if username or email is alredy taken
        {
            $result_fetch=mysqli_fetch_assoc($result);
            if($result_fetch['username']==$_POST['username'])
            {
            //error for user name alredy register
                echo"
               <script>
               alert('$result_fetch[username]-Username is alredy match ');
              window.location.href='home.php';
               </script>";
            }  
            else
            {
             //alredy email registered
             echo"
             <script>
              alert('$result_fetch[email]-E-mail is alredy registered ');
                window.location.href='home.php';
              </script>";
             }
         }
       else//it will be executed if no one has taken username or email before
       {
          $v_code=bin2hex(random_bytes(20));
          $password=password_hash($_POST['password'],PASSWORD_BCRYPT);
        $query="INSERT INTO `registered_user`(`user_id`, `full_name`, `username`, `email`, `password`,`verification_code`, `is_verified`) VALUES ('$user_id','$_POST[fullname]','$_POST[username]','$_POST[email]','$password','$v_code','0')";
          if(mysqli_query($conn,$query)&& sendMail($_POST['email'],$v_code))//if data inserted successfully
          {
            echo"
      <script>
       alert('Verification Link Send on Email Successfully');
       window.location.href='home.php';
       </script>";
       }
      else//if data cannot be inserted
      {
            echo"
      <script>
       alert('Server Down ');
       window.location.href='home.php';
       </script>";
       }
      }
          
    }
    else
    {
      echo"
      <script>
       alert('Cannot Run ');
       window.location.href='home.php';
       </script>";
      
    }
 }
?>