<html>
<head>
    <style>
        body{
           background-color: #e3e3e3; 
        }
        table{
            background-color: white;
        }
        .update,.delete{
    background-color: orange;
    color: white;
    border: 0;
    outline: none;
    border-radius: 5px;
    height: 23px;
    width: 80px;
    font-weight: bold;
    cursor: pointer;
  }
  .delete{
    background-color: orange;
  }
    </style>

</head>  

<?php 
$con=mysqli_connect("localhost","root","","noob");
if(mysqli_connect_error()){
    echo"<script> alert('cannot connect');</script>";
    exit();
}


error_reporting(0);
$query="SELECT * FROM `contact_us`";
$data=mysqli_query($con, $query);
// FOR TOTAL USER 
// $total=mysqli_num_rows($data);
// echo $total;

$total=mysqli_num_rows($data);
// echo $total;


if($total != 0)
{
    ?>
    <button type="button"><a href="http://localhost/p/Admin%20Panel.php">Home</a></button>
<h2 align="center" >Display all Records</h2>

<center><table border="3" cellspacing="7" width="100%">
    <tr>
    <th width="15%">Name</th>
     <th width="15%">Email</th>
     <th width="20%">Phone No.</th>
     <th width="20%">Comments</th>
     <th width="10%">Delete</th>
    </tr>
<?php
    // echo"Table has records";
  while($result=mysqli_fetch_assoc($data))
   {
    echo" <tr>
        <td>".$result['cuser']."</td>
        <td>".$result['cmail']."</td>
        <td>".$result['mobile']."</td>
        <td>".$result['comment']."</td>
        <td><a href='delete.php?id=$result[con_id]'><input type='submit' value='Delete' class='delete'></a></td>
    </tr>";
   }
 
}
    
else
    {
        echo"No records found";
    }
?>
</center></table></html>