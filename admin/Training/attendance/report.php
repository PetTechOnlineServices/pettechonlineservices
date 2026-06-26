<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

/*
|--------------------------------------------------------------------------
| FILTER FOR SUMMARY CARDS
|--------------------------------------------------------------------------
*/
$filter = '';

if(!empty($from) && !empty($to)){
    $filter = " AND attendance_date BETWEEN '$from' AND '$to'";
}

/*
|--------------------------------------------------------------------------
| SUMMARY STATISTICS
|--------------------------------------------------------------------------
*/
$total_present = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM attendance
WHERE status='Present'
$filter
"))['total'] ?? 0;

$total_absent = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM attendance
WHERE status='Absent'
$filter
"))['total'] ?? 0;

$total_late = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM attendance
WHERE status='Late'
$filter
"))['total'] ?? 0;

$total_records = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM attendance
WHERE 1=1
$filter
"))['total'] ?? 0;

/*
|--------------------------------------------------------------------------
| FILTER FOR MAIN REPORT TABLE
|--------------------------------------------------------------------------
*/
$where = '';

if(!empty($from) && !empty($to)){
    $where = " WHERE a.attendance_date BETWEEN '$from' AND '$to' ";
}

/*
|--------------------------------------------------------------------------
| ATTENDANCE REPORT
|--------------------------------------------------------------------------
*/
$query = mysqli_query($conn,"
SELECT
a.*,
t.full_name,
t.trainee_no,
c.course_name,
c.course_code,
s.training_date,
s.venue

FROM attendance a

LEFT JOIN trainees t
ON t.id = a.trainee_id

LEFT JOIN schedules s
ON s.id = a.schedule_id

LEFT JOIN courses c
ON c.id = s.course_id

$where

ORDER BY a.attendance_date DESC, t.full_name ASC
");
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Attendance Report</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
font-family:'Segoe UI',sans-serif;
background:#f4f6f9;
}

.container{
max-width:1400px;
margin:auto;
}

.card{
background:#fff;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
margin-bottom:20px;
}

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:20px;
}

.stat{
padding:25px;
border-radius:15px;
color:white;
}

.present{
background:linear-gradient(135deg,#198754,#41d68a);
}

.absent{
background:linear-gradient(135deg,#dc3545,#ff6b81);
}

.late{
background:linear-gradient(135deg,#ffc107,#ffda6a);
color:black;
}

.stat h2{
margin:0;
font-size:35px;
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

input{
padding:10px;
border:1px solid #ddd;
border-radius:8px;
}

.btn{
padding:10px 15px;
border:none;
border-radius:8px;
cursor:pointer;
text-decoration:none;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.badge{
padding:5px 10px;
border-radius:20px;
font-size:12px;
font-weight:bold;
}

.bg-success{
background:#d1e7dd;
color:#0f5132;
}

.bg-danger{
background:#f8d7da;
color:#842029;
}

.bg-warning{
background:#fff3cd;
color:#664d03;
}

@media(max-width:768px){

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

<h2>
<i class="fas fa-chart-bar"></i>
Attendance Report
</h2>

<div class="card">

<form method="GET">

<label>From Date</label>
<input type="date" name="from" value="<?= $from ?>">

<label>To Date</label>
<input type="date" name="to" value="<?= $to ?>">

<button class="btn btn-primary">
Generate Report
</button>

</form>

</div>

<div class="stats">

<div class="stat present">
<h2><?= $total_present ?></h2>
<p>Present</p>
</div>

<div class="stat absent">
<h2><?= $total_absent ?></h2>
<p>Absent</p>
</div>

<div class="stat late">
<h2><?= $total_late ?></h2>
<p>Late</p>
</div>

<div class="stat" style="background:linear-gradient(135deg,#0d6efd,#4f8cff);">
    <h2><?= $total_records ?></h2>
    <p>Total Records</p>
</div>

</div>

<div class="card">

<table>
<tr>
    <th>#</th>
    <th>Date</th>
    <th>Trainee No</th>
    <th>Trainee Name</th>
    <th>Course Code</th>
    <th>Course</th>
    <th>Training Date</th>
    <th>Venue</th>
    <th>Status</th>
</tr>
<?php
$n=1;

while($row=mysqli_fetch_assoc($query)):
?>

<tr>

<td><?= $n++ ?></td>

<td><?= date('d M Y', strtotime($row['attendance_date'])) ?></td>

<td><?= htmlspecialchars($row['trainee_no']) ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= htmlspecialchars($row['course_code']) ?></td>

<td><?= htmlspecialchars($row['course_name']) ?></td>

<td><?= date('d M Y', strtotime($row['training_date'])) ?></td>

<td><?= htmlspecialchars($row['venue']) ?></td>

<td>

<?php if($row['status']=='Present'): ?>
<span class="badge bg-success">Present</span>

<?php elseif($row['status']=='Absent'): ?>
<span class="badge bg-danger">Absent</span>

<?php else: ?>
<span class="badge bg-warning">Late</span>
<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>