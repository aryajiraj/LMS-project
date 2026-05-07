<?php
include("../config/auth.php");

if($user['role'] != 'admin'){
    header("Location: ../home.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Welcome Admin, <?php echo $user['name']; ?> 👑</h1>

<div class="dashboard">

<?php
$totalUsers = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
$totalStudents = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='student'")->fetch_assoc()['total'];
$totalTeachers = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='teacher'")->fetch_assoc()['total'];
?>

<div class="box">
   <h3>Total Users</h3>
   <p><?php echo $totalUsers; ?></p>
</div>

<div class="box">
   <h3>Total Students</h3>
   <p><?php echo $totalStudents; ?></p>
</div>

<div class="box">
   <h3>Total Teachers</h3>
   <p><?php echo $totalTeachers; ?></p>
</div>

</div>

<a href="../home.php">Back to Home</a>

</body>
</html>
