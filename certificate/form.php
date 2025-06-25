<html>
<head>
    <style>
        body{
           background-color: grey; 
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
<h2 align="center" ><mark>Certificate Generating process</mark></h2>

<center><table border="3" cellspacing="7" width="20%">
    <tr>
    <th width="10%">Name</th>
    
     
    </tr>
<?php
    // echo"Table has records";
  while($result=mysqli_fetch_assoc($data))
   {
    echo" <tr>
        <td>".$result['full_name']."</td></tr>
        
       <tr><td><a href='update.php?id=$result[id]'><input type='submit' value='Update' class='update'></a>
    </tr>";
   }

}
    
else
    {
        echo"No records found";
    }
?>
</center></table></html>