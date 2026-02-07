<?php
if(isset($_POST['btnsubmit']))
{
    $player_id = $_POST['id'];
    $name = $_POST['name'];
    $age = $_POST['age'];   
    $jersey = $_POST['jersey'];
    $role = $_POST['role'];
    $batting = $_POST['batting_style'];
    $bowling = $_POST['bowling_style'];
    $matches = $_POST['matches'];

    $color = "";
    if ($role == "Batsman") {
        $color = "blue";
    } elseif ($role == "Bowler") {
        $color = "orange";
    } elseif ($role == "All-Rounder") {
        $color = "red";
    }

    echo "<table border='1' cellpadding='6' style='color:$color;'>";
    echo "<tr><td>Player ID</td><td>$player_id</td></tr>";
    echo "<tr><td>Player Name</td><td>$name</td></tr>";
    echo "<tr><td>Age</td><td>$age</td></tr>";
    echo "<tr><td>Jersey Number</td><td>$jersey</td></tr>";
    echo "<tr><td>Playing Role</td><td>$role</td></tr>";
    echo "<tr><td>Batting Style</td><td>$batting</td></tr>";
    echo "<tr><td>Bowling Style</td><td>$bowling</td></tr>";
    echo "<tr><td>Total Matches Played</td><td>$matches</td></tr>";
    echo "</table>";

}

?>