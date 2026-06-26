<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$courses = mysqli_query($conn,"
SELECT id,course_name,course_code
FROM courses
ORDER BY course_name ASC
");

if(isset($_POST['save'])){

    $course_id = (int)$_POST['course_id'];
    $title = mysqli_real_escape_string($conn,trim($_POST['title']));
    $assessment_type = mysqli_real_escape_string($conn,$_POST['assessment_type']);
    $total_marks = (float)$_POST['total_marks'];
    $assessment_date = $_POST['assessment_date'];
    $status = mysqli_real_escape_string($conn,$_POST['status']);
    $description = mysqli_real_escape_string($conn,trim($_POST['description']));

    if(
        empty($course_id) ||
        empty($title) ||
        empty($assessment_type) ||
        empty($assessment_date)
    ){

        $_SESSION['error']="Please fill all required fields.";

    }else{

        $insert=mysqli_query($conn,"
        INSERT INTO assessments(

            course_id,
            title,
            assessment_type,
            total_marks,
            assessment_date,
            description,
            status

        )

        VALUES(

            '$course_id',
            '$title',
            '$assessment_type',
            '$total_marks',
            '$assessment_date',
            '$description',
            '$status'

        )
        ");

        if($insert){

            $_SESSION['success']="Assessment created successfully.";

            header("Location:index.php");
            exit;

        }else{

            $_SESSION['error']="Failed to create assessment.";
        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Create Assessment</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:Segoe UI,sans-serif;
margin:0;
padding:20px;
}

.container{
max-width:900px;
margin:auto;
}

.card{

background:white;

padding:30px;

border-radius:18px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}

h2{

margin-top:0;
color:#333;

}

.row{

display:grid;

grid-template-columns:1fr 1fr;

gap:20px;

margin-bottom:20px;

}

.form-group{

display:flex;

flex-direction:column;

}

label{

margin-bottom:8px;

font-weight:600;

}

input,
select,
textarea{

padding:12px;

border:1px solid #ddd;

border-radius:8px;

font-size:15px;

}

textarea{

height:120px;
resize:vertical;

}

.buttons{

margin-top:20px;

display:flex;

gap:10px;

}

.btn{

padding:12px 18px;

border:none;

border-radius:8px;

text-decoration:none;

cursor:pointer;

font-size:15px;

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

.error{

background:#f8d7da;
color:#842029;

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
   <div class= "main">
<div class="container">

<div class="card">

<h2>

<i class="fas fa-plus-circle"></i>

Create Assessment

</h2>

<?php
if(isset($_SESSION['error'])){
?>

<div class="alert error">

<?= $_SESSION['error']; ?>

</div>

<?php
unset($_SESSION['error']);
}
?>

<form method="POST">

<div class="row">

<div class="form-group">

<label>Course *</label>

<select name="course_id" required>

<option value="">Select Course</option>

<?php while($course=mysqli_fetch_assoc($courses)){ ?>

<option value="<?= $course['id'] ?>">

<?= htmlspecialchars($course['course_name']) ?>

<?php
if(!empty($course['course_code'])){
echo " (".$course['course_code'].")";
}
?>

</option>

<?php } ?>

</select>

</div>

<div class="form-group">

<label>Assessment Title *</label>

<input
type="text"
name="title"
placeholder="Example: Final Examination"
required>

</div>

</div>

<div class="row">

<div class="form-group">

<label>Assessment Type *</label>

<select name="assessment_type" required>

<option>Quiz</option>
<option>Assignment</option>
<option>CAT</option>
<option>Exam</option>
<option>Practical</option>

</select>

</div>

<div class="form-group">

<label>Total Marks *</label>

<input
type="number"
name="total_marks"
value="100"
min="1"
required>

</div>

</div>

<div class="row">

<div class="form-group">

<label>Assessment Date *</label>

<input
type="date"
name="assessment_date"
required>

</div>

<div class="form-group">

<label>Status</label>

<select name="status">

<option value="Active">Active</option>
<option value="Draft">Draft</option>
<option value="Closed">Closed</option>

</select>

</div>

</div>

<div class="form-group">

<label>Description</label>

<textarea
name="description"
placeholder="Assessment instructions or description..."></textarea>

</div>

<div class="buttons">

<button
type="submit"
name="save"
class="btn btn-primary">

<i class="fas fa-save"></i>

Save Assessment

</button>

<a href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

</form>

</div>

</div>

</body>

</html>