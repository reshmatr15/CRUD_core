<html>
    <head>
        <title>Employee Registration</title>
        <link rel="stylesheet" href="assets/css/style.css">
        <style>
            form#center {
                 margin-left: auto;
            margin-right: auto;
            }
            </style>
    </head>
    <body>
        <h2 align="center">Employee Registration Form</h2>
        <div class="form">
            
            <div class="subtitle"> Registration Form</div>
            
        <form id="center" action="" method="post" align="center">
            
            
            <div class="input-container ic1">
                 <label for="name">Full Name:</label>
            <input type="text" id="name" name="name"  required>
            
           
</div>
<div class="input-container ic2">
    <label for="email">Contact No:</label>
<input type="number" id="contact" name="contact" required >
         


</div>
           
        <div class="input-container ic2">
            <label for="position">Salary:</label>
            <input type="number" id="salary" name="salary" required>
            
             
        </div>

            <div class="input-container ic2">
                <label for="department">Department:</label>
            <input type="text" id="department" name="department" required>
            

</div>
            <input class="submit" type="submit" value="Register" name="submit">
</div> 
        </form>
        </body>
    </html>


    <?php
   
    if(isset($_POST['submit'])) {
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $salary = $_POST['salary'];
        $position = $_POST['department'];

        require_once("db.php");
        $sql = "INSERT INTO employee(id,ename,salary,position,contact) VALUES ('','$name', '$salary', '$position', '$contact')";

        if ($conn->query($sql)) {
            echo "<script>alert('New employee registered successfully');</script>";
            header("Location: index.php");
        } else {
            echo "Error: ". $conn->error;
        }

    }
    ?>