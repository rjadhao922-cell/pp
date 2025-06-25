<!-- <?php
date_default_timezone_set('Asia/Mahe');

?> -->
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Course Register</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  </head>
</head>
<body>
   <hr>
<h1 style="color:#ff5e00;"><center>Course Register</center></h1>
<hr>
<div class="w-50 m-auto">
   <!-- <form action="https://api.web3forms.com/submit" method="POST"> -->

      <!-- Replace with your Access Key -->
      <!-- <input type="hidden" name="access_key" value="b3f872b0-195e-4fac-84a0-65e49831b0dc"> -->
  
   <form action="#" method="post" enctype="multipart/form-data">
        
         <div class="form-group">
            <label for="">Course Name</label>
            <input type="text" name="cname" id="" autocomplete="on" class="form-control"required>
         </div>
         <div class="form-group">
            <label for="">Discription</label>
            <input type="text" name="cdesc" id="" autocomplete="on" class="form-control" required>
         </div> 
         <div class="form-group">
            <label for="">Thumbnail</label>
            <input type="file" name="thumbnail" id="" autocomplete="on" class="form-control" required>
         </div>
         <div class="form-group">
		<label>Video Upload</label>
		<input type="file" name="video1" class="form-control"/>
	</div>
    <div class="form-group">
		<label>Video Upload</label>
		<input type="file" name="video2" class="form-control"/>
	</div>
    <div class="form-group">
		<label>Video Upload</label>
		<input type="file" name="video3" class="form-control"/>
	</div>
    <div class="form-group">
		<label>Video Upload</label>
		<input type="file" name="video4" class="form-control"/>
	</div><br>
         <input type="submit" class="btn btn-primary" name="submit" value="submit">
        
         <button type="bubbon" class="btn btn-orange" 
         style="background-color:#ff5e00;color:white;text-decoration: none;">
         <a href="http://localhost/p/Admin%20Panel.php" >Home</a></button>

   </form>
</div>
<br>

<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script> -->
</body>
</html>
<?php
 //error_reporting(0);
$con = mysqli_connect('localhost', 'root', '', 'noob');
	
if(!$con){
    die("Error: Failed to connect to database!");
}



// Check if the form is submitted
if(isset($_POST['submit']))
{

    $cname=$_POST['cname'];
    $cdesc=$_POST['cdesc'];
      // Directory where uploaded files will be saved
   $targetDir ="media/";
    // Path of the uploaded file
   $targetFilei = $targetDir . basename($_FILES["thumbnail"]["name"]);
   $targetFile1 = $targetDir . basename($_FILES["video1"]["name"]); 
   $targetFile2 = $targetDir . basename($_FILES["video2"]["name"]);
   $targetFile3 = $targetDir . basename($_FILES["video3"]["name"]);
   $targetFile4 = $targetDir . basename($_FILES["video4"]["name"]);
    // Check if the file is a PDF
   $fileType1 = strtolower(pathinfo($targetFile1,PATHINFO_EXTENSION));
   $fileType2 = strtolower(pathinfo($targetFile2,PATHINFO_EXTENSION));
   $fileType3 = strtolower(pathinfo($targetFile3,PATHINFO_EXTENSION));
   $fileType4 = strtolower(pathinfo($targetFile4,PATHINFO_EXTENSION));

   $fileTypei = strtolower(pathinfo($targetFilei,PATHINFO_EXTENSION));
//  print_r($fileType);
//  print_r($fileTypei); && $fileTypei != "jpg"

   if($fileType1 != "mp4" && $fileType2 != "mp4" && $fileType3 != "mp4" && $fileType4 != "mp4" ) {
       echo "Only MP4 files are allowed."."<br>";
       echo "Only JPG files are allowed.";
       exit();
   }
   // Check if file already exists
//    if (file_exists($targetFile) && file_exists($targetFilei) ) {
//v already exists.";
//     exit();


 ?>
 
  <?php
  error_reporting(0);
  //  Upload file
  $query="INSERT INTO `course`(`cname`, `cdesc`, `thumb`, `video1`,`video2`, `video3`, `video4`) 
  VALUES ('$cname','$cdesc','$targetFilei','$targetFile1','$targetFile2','$targetFile3','$targetFile4')";
 if (mysqli_query($con,$query)) {
    move_uploaded_file($_FILES["video1"]["tmp_name"], $targetFile1);
    move_uploaded_file($_FILES["video2"]["tmp_name"], $targetFile2);
    move_uploaded_file($_FILES["video3"]["tmp_name"], $targetFile3);
    move_uploaded_file($_FILES["video4"]["tmp_name"], $targetFile4);
     move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $targetFilei);
    echo " <script>
               alert('Course Uplopaded Succesfully');
              window.location.href='#';
            </script>";
} else {
    echo "Sorry, there was an error uploading your file.";
}
?>
<?php

//}
}
?>
</body>
</html> 
   
       
