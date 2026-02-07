<?php
    $Id = $_POST['txtId'];
    $Name = $_POST['txtName'];
    $Address = $_POST['txtAddress'];
    $Email = $_POST['txtEmail'];
    $Dob = $_POST['txtBod'];
    $Contact= $_POST['txtContact'];
    $Gender = $_POST['gender'];
    $Branch = $_POST['BranchSelect'];
    //$Hobbies = $_POST['checkboxId'];
    $color = "";
   
    if($Branch=='BCA'){
        $color = "red";
    }
    else if($Branch=="BScIT"){
        $color= "yellow";
    }
    else if($Branch=="MCA"){
        $color= "blue";
    }
    else if($Branch=="MScIT"){
        $color = "green";
    }

    echo "<table border = '1' >";
    echo '<tr><td>Id:</td><td>'.$Id.'<td/><tr/>';

    echo '<tr><td>Name:</td><td>'.$Name.'<td/><tr/>';
    echo '<tr><td>Address:</td><td>'.$Address.'<td/><tr/>';
    echo '<tr><td>Email:</td><td>'.$Email.'<td/><tr/>';
    echo '<tr><td>BirthDate:</td><td>'.$Dob.'<td/><tr/>';
    echo '<tr><td>Contact:</td><td>'.$Contact.'<td/><tr/>';
    echo '<tr><td>Gender:</td><td>'.$Gender.'<td/><tr/>';
    echo '<tr><td>Branch: </td>';
    echo '<td><p style=color:'.$color.'>'.$Branch.'</p> <td/><tr/>';
    echo "<tr><td>Hobbies: </td><td>";   
    foreach($_POST['checkboxId'] as $a)
    {
        echo $a.' ,';    
    }
    echo '<td/><tr/>';   
    echo '</table>';   
    

?>