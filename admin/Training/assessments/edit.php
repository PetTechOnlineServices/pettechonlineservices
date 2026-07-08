<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/*--------------------------------------------------
LOAD ASSESSMENT
---------------------------------------------------*/

$assessment = mysqli_query($conn,"
SELECT *
FROM assessments
WHERE id='$id'
");

if(mysqli_num_rows($assessment)==0){
    die("Assessment not found.");
}

$assessment = mysqli_fetch_assoc($assessment);

/*--------------------------------------------------
LOAD COURSES
---------------------------------------------------*/

$courses = mysqli_query($conn,"
SELECT id,course_name,course_code
FROM courses
ORDER BY course_name
");

/*--------------------------------------------------
UPDATE
---------------------------------------------------*/

if(isset($_POST['update'])){

    $course_id=(int)$_POST['course_id'];

    $title=mysqli_real_escape_string(
        $conn,
        trim($_POST['title'])
    );

    $assessment_type=mysqli_real_escape_string(
        $conn,
        $_POST['assessment_type']
    );

    $total_marks=(float)$_POST['total_marks'];

    $assessment_date=$_POST['assessment_date'];

    $description=mysqli_real_escape_string(
        $conn,
        trim($_POST['description'])
    );

    $status=mysqli_real_escape_string(
        $conn,
        $_POST['status']
    );

    if(
        empty($course_id) ||
        empty($title) ||
        empty($assessment_type) ||
        empty($assessment_date)
    ){

        $error="Please fill all required fields.";

    }else{

        $update=mysqli_query($conn,"
        UPDATE assessments

        SET

        course_id='$course_id',

        title='$title',

        assessment_type='$assessment_type',

        total_marks='$total_marks',

        assessment_date='$assessment_date',

        description='$description',

        status='$status'

        WHERE id='$id'
        ");

        if($update){

            $_SESSION['success']="Assessment updated successfully.";

            header("Location:view.php?id=".$id);

            exit;

        }else{

            $error="Failed to update assessment.";

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Edit Assessment</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{

margin:0;
padding:20px;

font-family:Segoe UI,sans-serif;

background:#f4f6f9;

}

.container{

max-width:950px;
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

font-weight:bold;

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

.btn{

padding:12px 18px;

border:none;

border-radius:8px;

cursor:pointer;

text-decoration:none;

display:inline-block;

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

border-radius:10px;

margin-bottom:20px;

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
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">
<body>

<div class="container">

<div class="card">

<h2>

<i class="fas fa-edit"></i>

Edit Assessment

</h2>

<?php if(isset($error)): ?>

<div class="alert">

<?= $error ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="row">

<div class="form-group">

<label>Course *</label>

<select name="course_id" required>

<option value="">Select Course</option>

<?php while($course=mysqli_fetch_assoc($courses)): ?>

<option
value="<?= $course['id'] ?>"
<?= $course['id']==$assessment['course_id']?'selected':''; ?>>

<?= htmlspecialchars($course['course_name']) ?>

<?php
if(!empty($course['course_code'])){
echo " (".$course['course_code'].")";
}
?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="form-group">

<label>Assessment Title *</label>

<input

type="text"

name="title"

value="<?= htmlspecialchars($assessment['title']) ?>"

required>

</div>

</div>

<div class="row">

<div class="form-group">

<label>Assessment Type *</label>

<select name="assessment_type">

<option value="Quiz"
<?= $assessment['assessment_type']=="Quiz"?"selected":""; ?>>
Quiz
</option>

<option value="Assignment"
<?= $assessment['assessment_type']=="Assignment"?"selected":""; ?>>
Assignment
</option>

<option value="CAT"
<?= $assessment['assessment_type']=="CAT"?"selected":""; ?>>
CAT
</option>

<option value="Exam"
<?= $assessment['assessment_type']=="Exam"?"selected":""; ?>>
Exam
</option>

<option value="Practical"
<?= $assessment['assessment_type']=="Practical"?"selected":""; ?>>
Practical
</option>

</select>

</div>

<div class="form-group">

<label>Total Marks *</label>

<input

type="number"

name="total_marks"

value="<?= $assessment['total_marks'] ?>"

required>

</div>

</div>
<div class="row">

<div class="form-group">

<label>Assessment Date *</label>

<input
type="date"
name="assessment_date"
value="<?= htmlspecialchars($assessment['assessment_date']) ?>"
required>

</div>

<div class="form-group">

<label>Status *</label>

<select name="status">

<option value="Draft"
<?= ($assessment['status']=="Draft") ? "selected" : "" ?>>

Draft

</option>

<option value="Active"
<?= ($assessment['status']=="Active") ? "selected" : "" ?>>

Active

</option>

<option value="Closed"
<?= ($assessment['status']=="Closed") ? "selected" : "" ?>>

Closed

</option>

</select>

</div>

</div>

<div class="form-group">

<label>Description</label>

<textarea
name="description"
placeholder="Assessment description..."><?= htmlspecialchars($assessment['description'] ?? '') ?></textarea>

</div>

<br>

<div style="display:flex;gap:10px;flex-wrap:wrap;">

<button
type="submit"
name="update"
class="btn btn-primary">

<i class="fas fa-save"></i>

Update Assessment

</button>

<a
href="view.php?id=<?= $id ?>"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Cancel

</a>

</div>

</form>

</div>

</div>

</body>

</html>