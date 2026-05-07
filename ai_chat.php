$user_id = $_SESSION['id'];

$sql = "SELECT courses.title 
        FROM enrollments 
        JOIN courses ON enrollments.course_id = courses.id 
        WHERE enrollments.student_id='$user_id'";

$res = $conn->query($sql);
$user_courses = [];

while($row = $res->fetch_assoc()){
    $user_courses[] = $row['title'];
}

$data = json_encode([
    "query" => $query,
    "user_courses" => $user_courses
]);