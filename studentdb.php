<?php
if(isset($_POST['btnsub']))
{
    $Id = $_POST['txtId'];
    $Name = $_POST['txtName'];
    $Address = $_POST['txtAddress'];
    $Email = $_POST['txtEmail'];
    $Dob = $_POST['txtBod'];
    $Contact= $_POST['txtContact'];
    $Gender = $_POST['gender'];
    $Branch = $_POST['BranchSelect'];
    $Hobbies = implode(", ", $_POST['checkboxId']);  
    // foreach($_POST['checkboxId'] as $a)
    // {
    //     echo $a.' ,';    
    // }


    $conn =  mysqli_connect("localhost","root","","stu_db");
    $query =  "INSERT INTO student VALUES (null,'$Name','$Address','$Email','$Dob','$Contact','$Gender','$Branch','$Hobbies')";
    
    if(mysqli_query($conn,$query))
    {
        echo "Record Inserted....";   
    }
    else
        echo "Error";   
}
else
    header("Location: studentdb.html");
?>


<!-- 
CREATE TABLE student(
    id int AUTO_INCREMENT PRIMARY KEY,
    name varchar(50),
    address varchar(100),
    email varchar(65),
    birthdate date,
    contact int(10),
    gender varchar(10),
    branch varchar(45),
    hobbies varchar(255)

  
);     -->
