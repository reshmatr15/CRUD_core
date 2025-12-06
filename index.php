


<html>
    <head>
        <title>Show Employees List</title>
        <link rel="stylesheet" href="assets/css/style.css">
     
    </head>
    <body>
    <h2 align="center">Employee Details</h2>
<div class="container">
   
<table>

    <thead>
       
    
    
        <tr>
            <th>Employee Name</th>
            <th>Salary</th>
            <th>Designation</th>
            <th>Contact No</th>
            <th>Update</th>
            <th>Delete</th>

        </tr>
     
        </thead>
        <tbody>

<?php
require_once("db.php");
    $sql="select * from employee;";
    $result=$conn->query($sql);
    if($result->num_rows>0)
    {
        

         while($row=$result->fetch_assoc())
        {?>
         
             <tr><td><?php echo $row["ename"];?></td>
             <td><?php echo $row["salary"];?></td>
               <td><?php echo $row["position"];?></td>
                 <td><?php echo $row["contact"];?></td>
            <td><a href="edit.php?id=<?php echo $row['id'];?>">UPDATE</a></td>
            <td><a href="delete.php?id=<?php echo $row['id'];?>" onclick="return confirm('Are you sure you want to delete this user?')" >DELETE</a></td></tr>
        <?php
        }
    }
      ?>


</tbody>
    </table>
</div>

</body>
</html>