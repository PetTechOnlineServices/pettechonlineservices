<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$trainer = mysqli_query($conn,"
SELECT *
FROM trainers
WHERE id='$id'
");

if(mysqli_num_rows($trainer)==0){

    $_SESSION['error']="Trainer not found.";

    header("Location:index.php");
    exit;
}

$trainer = mysqli_fetch_assoc($trainer);

$total_sessions = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM schedules
WHERE trainer_id='$id'
")
)['total'];

$upcoming_sessions = mysqli_query($conn,"
SELECT
schedules.*,
courses.course_name
FROM schedules
LEFT JOIN courses
ON courses.id=schedules.course_id
WHERE schedules.trainer_id='$id'
ORDER BY training_date ASC
LIMIT 10
");

$assigned_courses = mysqli_query($conn,"
SELECT DISTINCT
courses.course_name,
courses.course_code,
courses.duration,
courses.fees
FROM schedules
LEFT JOIN courses
ON courses.id=schedules.course_id
WHERE schedules.trainer_id='$id'
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Trainer Profile</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

.container{
max-width:1400px;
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

.btn{
padding:10px 18px;
border:none;
border-radius:8px;
text-decoration:none;
cursor:pointer;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.btn-warning{
background:#ffc107;
color:black;
}

.card{
background:#fff;
padding:25px;
border-radius:15px;
box-shadow:0 3px 12px rgba(0,0,0,.08);
margin-bottom:20px;
}

.profile{
display:flex;
align-items:center;
gap:20px;
}

.avatar{
width:100px;
height:100px;
border-radius:50%;
background:#0d6efd;
color:white;
display:flex;
justify-content:center;
align-items:center;
font-size:40px;
font-weight:bold;
}

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:20px;
}

.stat-card{
padding:20px;
border-radius:15px;
color:white;
}

.stat-card h3{
margin:0;
font-size:35px;
}

.blue{
background:linear-gradient(135deg,#0d6efd,#5b9dff);
}

.green{
background:linear-gradient(135deg,#198754,#42d392);
}

.info-grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.info-item{
margin-bottom:15px;
}

.info-item label{
display:block;
font-weight:bold;
margin-bottom:5px;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#f8f9fa;
padding:12px;
text-align:left;
}

table td{
padding:12px;
border-bottom:1px solid #eee;
}

@media(max-width:768px){

.profile{
flex-direction:column;
text-align:center;
}

.info-grid{
grid-template-columns:1fr;
}

table{
display:block;
overflow-x:auto;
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
<i class="fas fa-user-tie"></i>
Trainer Profile
</h2>

<div>

<a href="edit.php?id=<?= $trainer['id'] ?>"
class="btn btn-warning">
<i class="fas fa-edit"></i>
Edit
</a>

<a href="index.php"
class="btn btn-primary">
<i class="fas fa-arrow-left"></i>
Back
</a>

</div>

</div>

<!-- PROFILE -->

<div class="card">

<div class="profile">

<div class="avatar">
<?= strtoupper(substr($trainer['full_name'],0,1)) ?>
</div>

<div>

<h2><?= htmlspecialchars($trainer['full_name']) ?></h2>

<p>
<i class="fas fa-chalkboard-teacher"></i>
<?= htmlspecialchars($trainer['specialization']) ?>
</p>

</div>

</div>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat-card blue">

<h3><?= $total_sessions ?></h3>

<p>Total Training Sessions</p>

</div>

<div class="stat-card green">

<h3><?= mysqli_num_rows($assigned_courses) ?></h3>

<p>Assigned Courses</p>

</div>

</div>

<!-- DETAILS -->

<div class="card">

<h3>Trainer Information</h3>

<div class="info-grid">

<div>

<div class="info-item">
<label>Trainer Number</label>
<?= htmlspecialchars($trainer['trainer_no']) ?>
</div>

<div class="info-item">
<label>Phone Number</label>
<?= htmlspecialchars($trainer['phone']) ?>
</div>

<div class="info-item">
<label>Email Address</label>
<?= htmlspecialchars($trainer['email']) ?>
</div>

</div>

<div>

<div class="info-item">
<label>Specialization</label>
<?= htmlspecialchars($trainer['specialization']) ?>
</div>

<div class="info-item">
<label>Qualification</label>
<?= htmlspecialchars($trainer['qualification']) ?>
</div>

<div class="info-item">
<label>Created Date</label>
<?= date('d M Y',strtotime($trainer['created_at'])) ?>
</div>

</div>

</div>

</div>

<!-- ASSIGNED COURSES -->

<div class="card">

<h3>
<i class="fas fa-book"></i>
Assigned Courses
</h3>

<table>

<tr>
<th>Course Code</th>
<th>Course Name</th>
<th>Duration</th>
<th>Fees</th>
</tr>

<?php if(mysqli_num_rows($assigned_courses)>0): ?>

<?php while($course=mysqli_fetch_assoc($assigned_courses)): ?>

<tr>

<td><?= htmlspecialchars($course['course_code']) ?></td>

<td><?= htmlspecialchars($course['course_name']) ?></td>

<td><?= htmlspecialchars($course['duration']) ?></td>

<td>KES <?= number_format($course['fees'],2) ?></td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="4" align="center">
No assigned courses found.
</td>
</tr>

<?php endif; ?>

</table>

</div>

<!-- UPCOMING SESSIONS -->

<div class="card">

<h3>
<i class="fas fa-calendar-alt"></i>
Training Sessions
</h3>

<table>

<tr>
<th>Course</th>
<th>Date</th>
<th>Start</th>
<th>End</th>
<th>Venue</th>
</tr>

<?php if(mysqli_num_rows($upcoming_sessions)>0): ?>

<?php while($session=mysqli_fetch_assoc($upcoming_sessions)): ?>

<tr>

<td><?= htmlspecialchars($session['course_name']) ?></td>

<td><?= $session['training_date'] ?></td>

<td><?= date('h:i A',strtotime($session['start_time'])) ?></td>

<td><?= date('h:i A',strtotime($session['end_time'])) ?></td>

<td><?= htmlspecialchars($session['venue']) ?></td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="5" align="center">
No training sessions found.
</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

</div>

</body>
</html>