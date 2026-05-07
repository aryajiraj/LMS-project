

<?php
include("../config/auth.php");

if($user['role'] != 'teacher'){
    header("Location: ../home.php");
    exit();
}
?>


<?php
if(isset($_POST['submit'])){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $teacher_id = $user['id'];

    // Upload image
    $image = time()."_".$_FILES['thumbnail']['name'];
    $tmp_name = $_FILES['thumbnail']['tmp_name'];
    $folder = "../uploads/".$image;

    move_uploaded_file($tmp_name, $folder);

    $sql = "INSERT INTO courses (teacher_id, title, description, thumbnail)
            VALUES ('$teacher_id', '$title', '$description', '$image')";

    if($conn->query($sql)){
        $message = "Course Added Successfully!";
    } else {
        $message = "Error adding course!";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
   <title>Add Course</title>
   <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<h1>Add New Course</h1>

<?php if(isset($message)){ ?>
   <p style="color:green;"><?php echo $message; ?></p>
<?php } ?>

<form method="post" enctype="multipart/form-data">

   <input type="text" name="title" placeholder="Course Title" required class="box">

   <textarea name="description" placeholder="Course Description" required class="box"></textarea>

   <input type="file" name="thumbnail" required class="box">

   <button type="submit" name="submit">Add Course</button>

</form>

</body>
</html>
