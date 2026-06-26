<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$trainee_id = (int)$_GET['id'];

$trainee = mysqli_query($conn,"
SELECT *
FROM trainees
WHERE id='$trainee_id'
");

if(mysqli_num_rows($trainee)==0){

    $_SESSION['error']="Trainee not found.";

    header("Location:index.php");
    exit;
}

$trainee = mysqli_fetch_assoc($trainee);

$courses = mysqli_query($conn,"
SELECT *
FROM courses
ORDER BY course_name ASC
");

$message='';

if(isset($_POST['enroll'])){

    $course_id = (int)$_POST['course_id'];
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    $check = mysqli_query($conn,"
    SELECT id
    FROM enrollments
    WHERE trainee_id='$trainee_id'
    AND course_id='$course_id'
    ");

    if(mysqli_num_rows($check)>0){

        $message="
        <div class='alert danger'>
            Trainee is already enrolled in this course.
        </div>";

    }else{

        $insert = mysqli_query($conn,"
        INSERT INTO enrollments(
            trainee_id,
            course_id,
            enrollment_date,
            status
        )
        VALUES(
            '$trainee_id',
            '$course_id',
            CURDATE(),
            '$status'
        )
        ");

        if($insert){

            $_SESSION['success'] =
            'Course enrollment completed successfully.';

            header("Location:view.php?id=".$trainee_id);
            exit;

        }else{

            $message="
            <div class='alert danger'>
                Failed to enroll trainee.
            </div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Enroll Trainee</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container{
max-width:900px;
margin:auto;
}

.page-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.row{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.form-group{
margin-bottom:20px;
}

label{
display:block;
font-weight:600;
margin-bottom:8px;
}

input,
select{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
font-size:15px;
box-sizing:border-box;
}

.btn{
padding:12px 20px;
border:none;
border-radius:8px;
cursor:pointer;
text-decoration:none;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.btn-secondary{
background:#6c757d;
color:white;
}

.alert{
padding:15px;
border-radius:8px;
margin-bottom:20px;
}

.danger{
background:#f8d7da;
color:#842029;
}

.info-box{
background:#eef5ff;
padding:15px;
border-radius:10px;
margin-bottom:20px;
}

.actions{
display:flex;
gap:10px;
}

@media(max-width:768px){

.row{
grid-template-columns:1fr;
}

.page-header{
flex-direction:column;
align-items:flex-start;
gap:10px;
}

}

</style>

</head>

<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">

<div class="container">

<div class="page-header">

<h2>
<i class="fas fa-user-plus"></i>
Enroll Trainee
</h2>

<a href="view.php?id=<?= $trainee_id ?>"
class="btn btn-secondary">
<i class="fas fa-arrow-left"></i>
Back
</a>

</div>

<?= $message ?>

<div class="info-box">

<h3><?= htmlspecialchars($trainee['full_name']) ?></h3>

<p>
<strong>Trainee No:</strong>
<?= htmlspecialchars($trainee['trainee_no']) ?>
</p>

<p>
<strong>Phone:</strong>
<?= htmlspecialchars($trainee['phone']) ?>
</p>

</div>

<div class="card">

<form method="POST">

<div class="row">

<div class="form-group">

<label>Select Course</label>

<select name="course_id" required>

<option value="">
Choose Course
</option>

<?php while($course=mysqli_fetch_assoc($courses)): ?>

<option value="<?= $course['id'] ?>">

<?= htmlspecialchars($course['course_code']) ?>
 -
<?= htmlspecialchars($course['course_name']) ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="form-group">

<label>Status</label>

<select name="status" required>

<option value="Active">
Active
</option>

<option value="Completed">
Completed
</option>

<option value="Dropped">
Dropped
</option>

</select>

</div>

</div>

<div class="form-group">

<label>Enrollment Date</label>

<input
type="text"
value="<?= date('d M Y') ?>"
readonly>

</div>

<div class="actions">

<button
type="submit"
name="enroll"
class="btn btn-primary">

<i class="fas fa-save"></i>
Enroll Trainee

</button>

<a href="view.php?id=<?= $trainee_id ?>"
class="btn btn-secondary">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

</body>
</html>