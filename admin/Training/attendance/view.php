<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"
SELECT
a.*,
t.full_name,
t.trainee_no,
t.phone,
t.email,

c.course_name,
c.course_code,

s.training_date,
s.start_time,
s.end_time,
s.venue

FROM attendance a

LEFT JOIN trainees t
ON t.id = a.trainee_id

LEFT JOIN schedules s
ON s.id = a.schedule_id

LEFT JOIN courses c
ON c.id = s.course_id

WHERE a.id='$id'
");

if(mysqli_num_rows($query)==0){

    $_SESSION['error']="Attendance record not found.";

    header("Location:index.php");
    exit;
}

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Attendance Details</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container{
max-width:1200px;
margin:auto;
}

.header{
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
margin-bottom:20px;
}

.grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.info{
margin-bottom:15px;
}

.info label{
display:block;
font-weight:bold;
color:#555;
margin-bottom:5px;
}

.btn{
padding:10px 15px;
border:none;
border-radius:8px;
text-decoration:none;
cursor:pointer;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.badge{
padding:8px 15px;
border-radius:20px;
font-size:13px;
font-weight:bold;
}

.present{
background:#d1e7dd;
color:#0f5132;
}

.absent{
background:#f8d7da;
color:#842029;
}

.late{
background:#fff3cd;
color:#664d03;
}

@media(max-width:768px){

.grid{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">
<div class="container">

<div class="header">

<h2>
<i class="fas fa-check-circle"></i>
Attendance Details
</h2>

<a href="index.php" class="btn btn-primary">
<i class="fas fa-arrow-left"></i>
Back
</a>

</div>

<!-- ATTENDANCE DETAILS -->

<div class="card">

<h3>Attendance Information</h3>

<div class="grid">

<div class="info">
<label>Attendance Date</label>
<?= $row['attendance_date'] ?>
</div>

<div class="info">
<label>Status</label>

<?php
$status = strtolower($row['status']);
?>

<span class="badge <?= $status ?>">
<?= $row['status'] ?>
</span>

</div>

</div>

</div>

<!-- TRAINEE DETAILS -->

<div class="card">

<h3>Trainee Information</h3>

<div class="grid">

<div class="info">
<label>Trainee Number</label>
<?= htmlspecialchars($row['trainee_no']) ?>
</div>

<div class="info">
<label>Full Name</label>
<?= htmlspecialchars($row['full_name']) ?>
</div>

<div class="info">
<label>Phone</label>
<?= htmlspecialchars($row['phone']) ?>
</div>

<div class="info">
<label>Email</label>
<?= htmlspecialchars($row['email']) ?>
</div>

</div>

</div>

<!-- COURSE DETAILS -->

<div class="card">

<h3>Course Information</h3>

<div class="grid">

<div class="info">
<label>Course Code</label>
<?= htmlspecialchars($row['course_code']) ?>
</div>

<div class="info">
<label>Course Name</label>
<?= htmlspecialchars($row['course_name']) ?>
</div>

</div>

</div>

<!-- SCHEDULE DETAILS -->

<div class="card">

<h3>Schedule Information</h3>

<div class="grid">

<div class="info">
<label>Training Date</label>
<?= $row['training_date'] ?>
</div>

<div class="info">
<label>Venue</label>
<?= htmlspecialchars($row['venue']) ?>
</div>

<div class="info">
<label>Start Time</label>
<?= date('h:i A',strtotime($row['start_time'])) ?>
</div>

<div class="info">
<label>End Time</label>
<?= date('h:i A',strtotime($row['end_time'])) ?>
</div>

</div>

</div>

</div>

</body>
</html>