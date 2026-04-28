<?php
$server="localhost";
$user="root";
$password="";
$database="portfoliodb";
try {
    $connect=mysqli_connect($server,$user,$password,$database);
} catch (\Exception $e) {
   echo "error connecting to db";
}


?>