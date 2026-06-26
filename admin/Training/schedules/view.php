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
s.*,
c.course_name,
c.course_code,
c.duration,
c.fees,
t.full_name AS trainer_name,
t.phone AS trainer_phone,
t.email AS trainer_email

FROM schedules s

LEFT JOIN courses c
ON c.id = s.course_id

LEFT JOIN trainers t
ON t.id = s.trainer_id

WHERE s.id='$id'
");

if(mysqli_num_rows($query)==0){

    $_SESSION['error'] = "Schedule not found.";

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

<title>Schedule Details</title>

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
margin-bottom:20px;
}

.profile-header{
background:linear-gradient(135deg,#0d6efd,#4f8cff);
color:white;
padding:30px;
border-radius:15px;
}

.profile-header h2{
margin:0;
}

.grid{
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
color:#555;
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

.cancelled{
background:#f8d7da;
color:#842029;
}

@media(max-width:768px){

.grid{
grid-template-columns:1fr;
}

.page-header{
flex-direction:column;
gap:10px;
align-items:flex-start;
}

}

</style>

</head>
<?php include '../../../admin/admin_sidebar.php'; ?>
<body>

<div class="main">

<div class="container">

<div class="page-header">

<h2>
<i class="fas fa-calendar-check"></i>
Schedule Details
</h2>

<div>

<a href="edit.php?id=<?= $row['id'] ?>"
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

<!-- HEADER -->

<div class="profile-header">

<h2>
<?= htmlspecialchars($row['course_name']) ?>
</h2>

<p>
Course Code:
<strong>
<?= htmlspecialchars($row['course_code']) ?>
</strong>
</p>

</div>

<br>

<!-- COURSE INFORMATION -->

<div class="card">

<h3>
<i class="fas fa-book"></i>
Course Information
</h3>

<div class="grid">

<div>

<div class="info-item">
<label>Course Name</label>
<?= htmlspecialchars($row['course_name']) ?>
</div>

<div class="info-item">
<label>Course Code</label>
<?= htmlspecialchars($row['course_code']) ?>
</div>

</div>

<div>

<div class="info-item">
<label>Duration</label>
<?= htmlspecialchars($row['duration']) ?>
</div>

<div class="info-item">
<label>Fees</label>
KES <?= number_format($row['fees'],2) ?>
</div>

</div>

</div>

</div>

<!-- TRAINER INFORMATION -->

<div class="card">

<h3>
<i class="fas fa-user-tie"></i>
Trainer Information
</h3>

<div class="grid">

<div>

<div class="info-item">
<label>Trainer Name</label>
<?= htmlspecialchars($row['trainer_name']) ?>
</div>

<div class="info-item">
<label>Phone</label>
<?= htmlspecialchars($row['trainer_phone']) ?>
</div>

</div>

<div>

<div class="info-item">
<label>Email</label>
<?= htmlspecialchars($row['trainer_email']) ?>
</div>

</div>

</div>

</div>

<!-- SCHEDULE INFORMATION -->

<div class="card">

<h3>
<i class="fas fa-clock"></i>
Training Schedule
</h3>

<div class="grid">

<div>

<div class="info-item">
<label>Training Date</label>

<?= date(
'd M Y',
strtotime($row['training_date'])
) ?>

</div>

<div class="info-item">
<label>Venue</label>

<?= htmlspecialchars($row['venue']) ?>

</div>

</div>

<div>

<div class="info-item">
<label>Start Time</label>

<?= date(
'h:i A',
strtotime($row['start_time'])
) ?>

</div>

<div class="info-item">
<label>End Time</label>

<?= date(
'h:i A',
strtotime($row['end_time'])
) ?>

</div>

</div>

</div>

<br>

<div class="info-item">

<label>Status</label>

<?php
$status = strtolower($row['status'] ?? 'active');
?>

<span class="badge <?= $status ?>">

<?= ucfirst($row['status'] ?? 'Active') ?>

</span>

</div>

</div>

<!-- CREATED DATE -->

<div class="card">

<h3>
<i class="fas fa-history"></i>
Record Information
</h3>

<div class="info-item">

<label>Created On</label>

<?= date(
'd M Y h:i A',
strtotime($row['created_at'])
) ?>

</div>

</div>

</div>

</div>

</body>
</html>