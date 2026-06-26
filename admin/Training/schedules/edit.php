<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$schedule = mysqli_query($conn,"
SELECT *
FROM schedules
WHERE id='$id'
");

if(mysqli_num_rows($schedule)==0){

    $_SESSION['error']="Schedule not found.";

    header("Location:index.php");
    exit;
}

$schedule = mysqli_fetch_assoc($schedule);

$message='';

if(isset($_POST['update'])){

    $course_id = (int)$_POST['course_id'];
    $trainer_id = (int)$_POST['trainer_id'];
    $training_date = $_POST['training_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];
    $venue = mysqli_real_escape_string($conn,$_POST['venue']);

    if(strtotime($start_time) >= strtotime($end_time)){

        $message = "
        <div class='alert danger'>
            End time must be later than start time.
        </div>";

    }else{

        $conflict = mysqli_query($conn,"
        SELECT id
        FROM schedules
        WHERE trainer_id='$trainer_id'
        AND training_date='$training_date'
        AND id != '$id'
        AND (
            ('$start_time' BETWEEN start_time AND end_time)
            OR
            ('$end_time' BETWEEN start_time AND end_time)
            OR
            (start_time BETWEEN '$start_time' AND '$end_time')
        )
        ");

        if(mysqli_num_rows($conflict)>0){

            $message = "
            <div class='alert danger'>
                Trainer already has another session during this period.
            </div>";

        }else{

            $update = mysqli_query($conn,"
            UPDATE schedules SET
            course_id='$course_id',
            trainer_id='$trainer_id',
            training_date='$training_date',
            start_time='$start_time',
            end_time='$end_time',
            venue='$venue'
            WHERE id='$id'
            ");

            if($update){

                $_SESSION['success'] =
                'Schedule updated successfully.';

                header("Location:index.php");
                exit;

            }else{

                $message = "
                <div class='alert danger'>
                    Failed to update schedule.
                </div>";
            }
        }
    }
}

$courses = mysqli_query($conn,"
SELECT *
FROM courses
ORDER BY course_name ASC
");

$trainers = mysqli_query($conn,"
SELECT *
FROM trainers
ORDER BY full_name ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Edit Schedule</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container{
max-width:1000px;
margin:auto;
}

.page-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.card{
background:#fff;
padding:25px;
border-radius:15px;
box-shadow:0 3px 12px rgba(0,0,0,.08);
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
margin-bottom:8px;
font-weight:600;
}

input,
select{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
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
margin-bottom:20px;
border-radius:8px;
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
Edit Training Schedule
</h2>

<a href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>
Back

</a>

</div>

<?= $message ?>

<div class="card">

<form method="POST">

<div class="row">

<div class="form-group">

<label>Course</label>

<select name="course_id" required>

<?php while($course=mysqli_fetch_assoc($courses)): ?>

<option
value="<?= $course['id'] ?>"
<?= ($schedule['course_id']==$course['id']) ? 'selected' : '' ?>>

<?= htmlspecialchars($course['course_name']) ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="form-group">

<label>Trainer</label>

<select name="trainer_id" required>

<?php while($trainer=mysqli_fetch_assoc($trainers)): ?>

<option
value="<?= $trainer['id'] ?>"
<?= ($schedule['trainer_id']==$trainer['id']) ? 'selected' : '' ?>>

<?= htmlspecialchars($trainer['full_name']) ?>

</option>

<?php endwhile; ?>

</select>

</div>

</div>

<div class="row">

<div class="form-group">

<label>Training Date</label>

<input
type="date"
name="training_date"
value="<?= $schedule['training_date'] ?>"
required>

</div>

<div class="form-group">

<label>Venue</label>

<input
type="text"
name="venue"
value="<?= htmlspecialchars($schedule['venue']) ?>"
required>

</div>

</div>

<div class="row">

<div class="form-group">

<label>Start Time</label>

<input
type="time"
name="start_time"
value="<?= substr($schedule['start_time'],0,5) ?>"
required>

</div>

<div class="form-group">

<label>End Time</label>

<input
type="time"
name="end_time"
value="<?= substr($schedule['end_time'],0,5) ?>"
required>

</div>

</div>

<div class="actions">

<button
type="submit"
name="update"
class="btn btn-primary">

<i class="fas fa-save"></i>
Update Schedule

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