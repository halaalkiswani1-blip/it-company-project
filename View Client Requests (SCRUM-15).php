<?php
$conn = mysqli_connect("localhost","root","","it_company");

$result = mysqli_query($conn,"SELECT * FROM requests");

while($row = mysqli_fetch_assoc($result))
{
    echo $row['id']." - ".
         $row['title']."<br>";
}
?>