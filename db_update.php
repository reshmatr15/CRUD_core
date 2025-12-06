<?php
if(isset($_POST['submit']))
{
    include("db.php");
    $name=$_POST['ename'];
    $id=$_POST['id'];
    $salary=$_POST['salary'];
    $position=$_POST['position'];   
    $contact=$_POST['contact'];
    
    
        $sql="UPDATE `employee` SET `ename` = '$name',`salary` = '$salary',`position` = '$position',`contact` = '$contact' WHERE `id` = '$id'";
        $conn->query($sql);
if ($conn->query($sql)) {
            echo "<script>alert('Employee details updated successfully');</script>";
            header("Location: index.php");
        } else {
            echo "Error: ". $conn->error;
        }
            
        
}

