<?php
include "config.php";

$subject=$_POST["subject"];
$yourname=$_POST["name"];
$email=$_POST["email"];
$entermessage = $_POST["message"] ?? '';

$sql="INSERT INTO `contactdb`(`Subject`, `Name`, `Email`, `Message`) VALUES ('$subject','$yourname','$email','$entermessage')";

if(mysqli_query($connect,$sql))
{
    header("Location: final.html");
}
else
    {
   echo "unable to save record";
}
?>