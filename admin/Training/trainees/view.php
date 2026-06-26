<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$trainee = mysqli_query($conn,"
SELECT *
FROM trainees
WHERE id='$id'
");

if(mysqli_num_rows($trainee)==0){

    $_SESSION['error']="Trainee not found.";

    header("Location:index.php");
    exit;
}

$trainee = mysqli_fetch_assoc($trainee);

$total_courses = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM enrollments
WHERE trainee_id='$id'
")
)['total'];

$enrollments = mysqli_query($conn,"
SELECT
enrollments.*,
courses.course_name,
courses.course_code,
courses.duration,
courses.fees
FROM enrollments
LEFT JOIN courses
ON courses.id = enrollments.course_id
WHERE enrollments.trainee_id='$id'
ORDER BY enrollments.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Trainee Profile</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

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

.btn-success{
background:#198754;
color:white;
}

.card{
background:white;
padding:25px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.05);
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
align-items:center;
justify-content:center;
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

.badge{
padding:6px 12px;
border-radius:20px;
font-size:12px;
font-weight:bold;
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
<i class="fas fa-user-graduate"></i>
Trainee Profile
</h2>

<div>

<a href="enroll.php?id=<?= $trainee['id'] ?>"
class="btn btn-success">
<i class="fas fa-plus-circle"></i>
Enroll Course
</a>

<a href="edit.php?id=<?= $trainee['id'] ?>"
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
<?= strtoupper(substr($trainee['full_name'],0,1)) ?>
</div>

<div>

<h2><?= htmlspecialchars($trainee['full_name']) ?></h2>

<p>
<i class="fas fa-id-card"></i>
<?= htmlspecialchars($trainee['trainee_no']) ?>
</p>

</div>

</div>

</div>

<!-- STATISTICS -->

<div class="stats">

<div class="stat-card blue">

<h3><?= $total_courses ?></h3>

<p>Total Enrolled Courses</p>

</div>

<div class="stat-card green">

<h3><?= date('Y') - date('Y',strtotime($trainee['created_at'])) ?></h3>

<p>Years in System</p>

</div>

</div>

<!-- PERSONAL DETAILS -->

<div class="card">

<h3>Personal Information</h3>

<div class="info-grid">

<div>

<div class="info-item">
<label>Trainee Number</label>
<?= htmlspecialchars($trainee['trainee_no']) ?>
</div>

<div class="info-item">
<label>Full Name</label>
<?= htmlspecialchars($trainee['full_name']) ?>
</div>

<div class="info-item">
<label>Gender</label>
<?= htmlspecialchars($trainee['gender']) ?>
</div>

<div class="info-item">
<label>ID Number</label>
<?= htmlspecialchars($trainee['id_number']) ?>
</div>

</div>

<div>

<div class="info-item">
<label>Phone Number</label>
<?= htmlspecialchars($trainee['phone']) ?>
</div>

<div class="info-item">
<label>Email Address</label>
<?= htmlspecialchars($trainee['email']) ?>
</div>

<div class="info-item">
<label>Registration Date</label>
<?= date('d M Y',strtotime($trainee['created_at'])) ?>
</div>

</div>

</div>

<div class="info-item">
<label>Address</label>
<?= nl2br(htmlspecialchars($trainee['address'])) ?>
</div>

</div>

<!-- ENROLLED COURSES -->

<div class="card">

<h3>
<i class="fas fa-book"></i>
Enrolled Courses
</h3>

<table>

<tr>
<th>#</th>
<th>Course Code</th>
<th>Course Name</th>
<th>Duration</th>
<th>Fees</th>
<th>Enrollment Date</th>
<th>Status</th>
</tr>

<?php

$count = 1;

if(mysqli_num_rows($enrollments)>0):

while($row=mysqli_fetch_assoc($enrollments)):

$status = strtolower($row['status']);
?>

<tr>

<td><?= $count++ ?></td>

<td><?= htmlspecialchars($row['course_code']) ?></td>

<td><?= htmlspecialchars($row['course_name']) ?></td>

<td><?= htmlspecialchars($row['duration']) ?></td>

<td>KES <?= number_format($row['fees'],2) ?></td>

<td><?= date('d M Y',strtotime($row['enrollment_date'])) ?></td>

<td>
<span class="badge <?= $status ?>">
<?= ucfirst($row['status']) ?>
</span>
</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="7" align="center">
No course enrollments found.
</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

</div>

</body>
</html>