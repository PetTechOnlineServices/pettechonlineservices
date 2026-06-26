<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$course = mysqli_query($conn,"
    SELECT *
    FROM courses
    WHERE id='$id'
");

if(mysqli_num_rows($course)==0){
    header("Location: index.php");
    exit;
}

$row = mysqli_fetch_assoc($course);

$message = '';

if(isset($_POST['update'])){

    $course_code = mysqli_real_escape_string($conn,$_POST['course_code']);
    $course_name = mysqli_real_escape_string($conn,$_POST['course_name']);
    $description = mysqli_real_escape_string($conn,$_POST['description']);
    $duration = mysqli_real_escape_string($conn,$_POST['duration']);
    $fees = mysqli_real_escape_string($conn,$_POST['fees']);
    $status = mysqli_real_escape_string($conn,$_POST['status']);

    $check = mysqli_query($conn,"
        SELECT id
        FROM courses
        WHERE course_code='$course_code'
        AND id != '$id'
    ");

    if(mysqli_num_rows($check)>0){

        $message = "
        <div class='alert danger'>
            Course code already exists.
        </div>";

    }else{

        mysqli_query($conn,"
            UPDATE courses SET
            course_code='$course_code',
            course_name='$course_name',
            description='$description',
            duration='$duration',
            fees='$fees',
            status='$status'
            WHERE id='$id'
        ");

        $message = "
        <div class='alert success'>
            Course updated successfully.
        </div>";

        $course = mysqli_query($conn,"
            SELECT *
            FROM courses
            WHERE id='$id'
        ");

        $row = mysqli_fetch_assoc($course);
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Course</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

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

.page-header h2{
margin:0;
}

.card{
background:#fff;
padding:25px;
border-radius:15px;
box-shadow:0 3px 12px rgba(0,0,0,.08);
}

.form-group{
margin-bottom:20px;
}

label{
display:block;
margin-bottom:8px;
font-weight:600;
}

input,
textarea,
select{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
font-size:15px;
}

textarea{
min-height:120px;
resize:vertical;
}

.row{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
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
margin-bottom:20px;
border-radius:8px;
}

.success{
background:#d1e7dd;
color:#0f5132;
}

.danger{
background:#f8d7da;
color:#842029;
}

.actions{
display:flex;
gap:10px;
}

@media(max-width:768px){

.row{
grid-template-columns:1fr;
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
<i class="fas fa-edit"></i>
Edit Course
</h2>

<a href="index.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i>
Back
</a>

</div>

<?= $message ?>

<div class="card">

<form method="POST">

<div class="row">

<div class="form-group">
<label>Course Code</label>
<input
type="text"
name="course_code"
value="<?= htmlspecialchars($row['course_code']) ?>"
required>
</div>

<div class="form-group">
<label>Course Name</label>
<input
type="text"
name="course_name"
value="<?= htmlspecialchars($row['course_name']) ?>"
required>
</div>

</div>

<div class="form-group">
<label>Description</label>

<textarea name="description"><?= htmlspecialchars($row['description']) ?></textarea>

</div>

<div class="row">

<div class="form-group">
<label>Duration</label>

<input
type="text"
name="duration"
value="<?= htmlspecialchars($row['duration']) ?>">

</div>

<div class="form-group">
<label>Course Fees (KES)</label>

<input
type="number"
step="0.01"
name="fees"
value="<?= $row['fees'] ?>">

</div>

</div>

<div class="form-group">

<label>Status</label>

<select name="status">

<option value="Active"
<?= $row['status']=='Active' ? 'selected' : '' ?>>
Active
</option>

<option value="Inactive"
<?= $row['status']=='Inactive' ? 'selected' : '' ?>>
Inactive
</option>

</select>

</div>

<div class="actions">

<button
type="submit"
name="update"
class="btn btn-primary">

<i class="fas fa-save"></i>
Update Course

</button>

<a href="index.php"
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