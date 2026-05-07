<?php
include("config/db.php");

$res = $conn->query("SELECT title, description FROM courses");
$data = [];

while($row = $res->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);