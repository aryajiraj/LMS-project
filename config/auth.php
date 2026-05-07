<?php
session_start();
include("db.php");

if(!isset($_SESSION['id'])){
    header("Location: ../login.php");
    exit();
}

$id = $_SESSION['id'];
$sql = "SELECT * FROM users WHERE id='$id'";
$result = $conn->query($sql);
$user = $result->fetch_assoc();
?>
