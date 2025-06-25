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

<?php include('connection.php');
error_reporting(0);
$query="SELECT * FROM `registered_user`";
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
    <th width="20%">Name</th>
    <th width="20%">User Name</th>
     <th width="20%">Email</th>
     <th width="20%"> Status</th>
     <th width="20%">Operation</th>
    </tr>
<?php
    // echo"Table has records";
  while($result=mysqli_fetch_assoc($data))
   {
    echo" <tr>
        <td>".$result['full_name']."</td>
        <td>".$result['username']."</td>
        <td>".$result['email']."</td>
        <td>".$result['is_verified']."</td>
        <td><a href='update.php?id=$result[id]'><input type='submit' value='Update' class='update'></a>
        <a href='delete.php?id=$result[id]'><input type='submit' value='Delete' class='delete'></a></td>
    </tr>";
   }

}
    
else
    {
        echo"No records found";
    }
?>
</center></table></html>