<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$search = $_GET['search'] ?? '';

$query = "
SELECT
s.id,
s.training_date,
s.start_time,
s.end_time,
s.venue,
s.status,
c.course_name,
c.course_code,
t.full_name AS trainer_name

FROM schedules s

LEFT JOIN courses c
ON c.id = s.course_id

LEFT JOIN trainers t
ON t.id = s.trainer_id

WHERE
c.course_name LIKE '%$search%'
OR c.course_code LIKE '%$search%'
OR t.full_name LIKE '%$search%'
OR s.venue LIKE '%$search%'

ORDER BY s.training_date DESC
";

$result = mysqli_query($conn,$query);

$total_schedules = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM schedules
")
)['total'];

$upcoming = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM schedules
WHERE training_date >= CURDATE()
")
)['total'];

$completed = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM schedules
WHERE training_date < CURDATE()
")
)['total'];

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Training Schedules</title>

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

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.05);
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

.stat-card h2{
margin:0;
font-size:35px;
}

.blue{
background:linear-gradient(135deg,#0d6efd,#5b9dff);
}

.green{
background:linear-gradient(135deg,#198754,#42d392);
}

.orange{
background:linear-gradient(135deg,#fd7e14,#ffb26b);
}

.search-form{
display:flex;
gap:10px;
}

.search-form input{
flex:1;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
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

.btn-danger{
background:#dc3545;
color:white;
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

.alert{
padding:15px;
border-radius:8px;
margin-bottom:15px;
}

.success{
background:#d1e7dd;
color:#0f5132;
}

.danger{
background:#f8d7da;
color:#842029;
}
.alert{
    padding:15px;
    border-radius:8px;
    margin-bottom:15px;
}

.success{
    background:#d1e7dd;
    color:#0f5132;
}

.danger{
    background:#f8d7da;
    color:#842029;
}

@media(max-width:768px){

.search-form{
flex-direction:column;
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
<?php if(isset($_SESSION['success'])): ?>
<div class="alert success">
    <?= $_SESSION['success']; ?>
</div>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert danger">
    <?= $_SESSION['error']; ?>
</div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>
<div class="main">

<div class="container">

<div class="page-header">

<h2>
<i class="fas fa-calendar-alt"></i>
Training Schedules
</h2>

<a href="create.php" class="btn btn-primary">
<i class="fas fa-plus"></i>
Create Schedule
</a>

</div>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert success">
<?= $_SESSION['success']; ?>
</div>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert danger">
<?= $_SESSION['error']; ?>
</div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<div class="stats">

<div class="stat-card blue">
<h2><?= $total_schedules ?></h2>
<p>Total Schedules</p>
</div>

<div class="stat-card green">
<h2><?= $upcoming ?></h2>
<p>Upcoming Trainings</p>
</div>

<div class="stat-card orange">
<h2><?= $completed ?></h2>
<p>Completed Trainings</p>
</div>

</div>

<div class="card">

<form method="GET" class="search-form">

<input
type="text"
name="search"
placeholder="Search course, trainer or venue..."
value="<?= htmlspecialchars($search) ?>">

<button class="btn btn-success">
<i class="fas fa-search"></i>
Search
</button>

</form>

</div>

<div class="card">

<table>

<tr>
<th>#</th>
<th>Course</th>
<th>Trainer</th>
<th>Date</th>
<th>Time</th>
<th>Venue</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

$count=1;

if(mysqli_num_rows($result)>0):

while($row=mysqli_fetch_assoc($result)):

$status = strtolower($row['status']);
?>

<tr>

<td><?= $count++ ?></td>

<td>
<?= htmlspecialchars($row['course_name']) ?>
<br>
<small><?= htmlspecialchars($row['course_code']) ?></small>
</td>

<td><?= htmlspecialchars($row['trainer_name']) ?></td>

<td>
<?= date('d M Y',
strtotime($row['training_date'])) ?>
</td>

<td>
<?= date('h:i A',
strtotime($row['start_time'])) ?>
-
<?= date('h:i A',
strtotime($row['end_time'])) ?>
</td>

<td><?= htmlspecialchars($row['venue']) ?></td>

<td>
<span class="badge <?= $status ?>">
<?= ucfirst($row['status']) ?>
</span>
</td>

<td>

<a href="view.php?id=<?= $row['id'] ?>"
class="btn btn-success">
<i class="fas fa-eye"></i>
</a>

<a href="edit.php?id=<?= $row['id'] ?>"
class="btn btn-warning">
<i class="fas fa-edit"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger"
onclick="return confirm('Are you sure you want to delete this schedule?');">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="8" align="center">
No schedules found.
</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

</div>

</body>
</html>