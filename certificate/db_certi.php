<?php
$con=mysqli_connect("localhost","root","","noob");
$res=mysqli_query($con,"SELECT * FROM student WHERE STATUS=0 LIMIT 1");
if(mysqli_num_rows($res)>0){
        header('content-type:image/jpeg');
        $font="BRUSHSCI.TTF";
        $image=imagecreatefromjpeg("Certificate.jpg");
        $color=imagecolorallocate($image,19,21,22);
        while($row=mysqli_fetch_assoc($res)){
            $name=$row['name'];
            imagettftext($image,50,0,430,350,$color,$font,$name);
            $date="6th April 2024";
            imagettftext($image,20,0,210,565,$color,"AGENCYR.TTF",$date);
            $file=time().'_'.$row['id'];
            imagejpeg($image,"img/".$file.".jpg");
            imagedestroy($image);
            mysqli_query($con,"UPDATE student set status=1 where id='".$row['id']."'");
           1 // mysqli_query($con,"UPDATE student set status=1 where id='.$row[id]'");
    }
}
?>