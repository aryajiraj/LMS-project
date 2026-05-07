<?php
$conn = new mysqli("localhost","root","","educa_db");

if($conn->connect_error){
    die("Connection Failed");
}
?>
