<!DOCTYPE html>
<html>
    <head>
        <title>Employee Update</title>
        <link rel="stylesheet" href="assets/css/style.css">
        <style>
            form.center {
                 margin-left: auto;
            margin-right: auto;
            }
            .b{
                background-color: #4CAF50;
    color: white;
    padding: 14px 20px;
    margin: 8px 0;
    border: none;
    cursor: pointer;
    width: 20%;
            }
            </style>
    </head>
    <body>
 <?php
      include("db.php");
    
    $sql="select * from employee where id='$_GET[id]';";
    $result=$conn->query($sql);
     $row=mysqli_fetch_assoc($result);
 ?>
 
     <h1 align="center">UPDATE FORM</h1>
<div class="form">
  <div class="subtitle">Update Form</div>
  
   <form action="db_update.php" method="post" class="center"> 
  
<input type="hidden" name="id" value="<?php echo $row['id']; ?>" required>
          

          <div class="input-container ic1">
    <label for="uname"><b>Employee</b></label>
    
    <input type="text" name="ename" value="<?php echo $row['ename']; ?>" required>
          </div>

<div class="input-container ic2">
    <label for="uname"><b>Salary</b></label>
    
    <input type="text" name="salary" value="<?php echo $row['salary']; ?>" required>
          </div>


<div class="input-container ic2">
    <label for="uname"><b>Designation</b></label>
     
    <input type="text" name="position" value="<?php echo $row['position']; ?>" required>
          </div>

<div class="input-container ic2">

    <label for="uname"><b>Contact No</b></label>
    
    <input type="text" name="contact" value="<?php echo $row['contact']; ?>" required>
          </div>

    
    
        
    <button class="submit" type="submit" name="submit">UPDATE DETAILS</button>
  
  </div>

  
</form>
</body>
</html>