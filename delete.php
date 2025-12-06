<?php
include("db.php");
    $id= $_GET['id'];

    $sql= "DELETE FROM `employee` WHERE id= $id ";

    $exe=$conn->query($sql);
   if($exe)
    { 
        echo "<script>alert('Record deleted successfully.');</script>";
        header('Location: index.php');
    } else {
        echo "Error deleting record: " . $conn->error;
    }
     


?>