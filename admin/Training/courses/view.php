<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$course = mysqli_query($conn,"
SELECT *
FROM courses
WHERE id='$id'
");

if(mysqli_num_rows($course)==0){
    header("Location:index.php");
    exit;
}

$course = mysqli_fetch_assoc($course);

$total_enrolled = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM enrollments
WHERE course_id='$id'
")
)['total'];

$trainees = mysqli_query($conn,"
SELECT
trainees.*,
enrollments.enrollment_date,
enrollments.status as enrollment_status
FROM enrollments
LEFT JOIN trainees
ON trainees.id=enrollments.trainee_id
WHERE enrollments.course_id='$id'
ORDER BY trainees.full_name ASC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Course Details</title>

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

.btn-success{
background:#198754;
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
font-size:35px;
margin:0;
}

.stat-card p{
margin-top:10px;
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
font-weight:bold;
display:block;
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

.badge{
padding:6px 10px;
border-radius:20px;
font-size:12px;
}

.active{
background:#d1e7dd;
color:#0f5132;
}

.completed{
background:#cff4fc;
color:#055160;
}

.dropped{
background:#f8d7da;
color:#842029;
}

@media(max-width:768px){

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
<i class="fas fa-book"></i>
<?= htmlspecialchars($course['course_name']) ?>
</h2>

<div>

<a href="edit.php?id=<?= $course['id'] ?>"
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

<!-- STATISTICS -->

<div class="stats">

<div class="stat-card blue">
<h3><?= $total_enrolled ?></h3>
<p>Total Enrolled Trainees</p>
</div>

<div class="stat-card green">
<h3>KES <?= number_format($course['fees'],2) ?></h3>
<p>Course Fees</p>
</div>

</div>

<!-- COURSE DETAILS -->

<div class="card">

<h3>Course Information</h3>

<div class="info-grid">

<div>

<div class="info-item">
<label>Course Code</label>
<?= htmlspecialchars($course['course_code']) ?>
</div>

<div class="info-item">
<label>Course Name</label>
<?= htmlspecialchars($course['course_name']) ?>
</div>

<div class="info-item">
<label>Duration</label>
<?= htmlspecialchars($course['duration']) ?>
</div>

</div>

<div>

<div class="info-item">
<label>Status</label>
<?= htmlspecialchars($course['status']) ?>
</div>

<div class="info-item">
<label>Created Date</label>
<?= date('d M Y',strtotime($course['created_at'])) ?>
</div>

</div>

</div>

<div class="info-item">
<label>Description</label>
<?= nl2br(htmlspecialchars($course['description'])) ?>
</div>

</div>

<!-- TRAINEES -->

<div class="card">

<h3>
<i class="fas fa-user-graduate"></i>
Enrolled Trainees
</h3>

<table>

<tr>
<th>#</th>
<th>Trainee No</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Enrollment Date</th>
<th>Status</th>
</tr>

<?php

$count=1;

if(mysqli_num_rows($trainees)>0):

while($row=mysqli_fetch_assoc($trainees)):
?>

<tr>

<td><?= $count++ ?></td>

<td><?= htmlspecialchars($row['trainee_no']) ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= htmlspecialchars($row['phone']) ?></td>

<td><?= htmlspecialchars($row['email']) ?></td>

<td><?= $row['enrollment_date'] ?></td>

<td>

<?php
$status = strtolower($row['enrollment_status']);
?>

<span class="badge <?= $status ?>">
<?= ucfirst($row['enrollment_status']) ?>
</span>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="7" style="text-align:center;">
No trainees enrolled in this course.
</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

</div>

</body>
</html>