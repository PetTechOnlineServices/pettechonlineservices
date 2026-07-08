<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';

// Statistics
$total_courses = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM courses"))['total'];

$total_trainers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM trainers"))['total'];

$total_trainees = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM trainees"))['total'];

$total_enrollments = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM enrollments"))['total'];

$total_certificates = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM certificates"))['total'];

$total_revenue = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(amount),0) total
FROM training_payments
"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Management Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        .stats-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:25px;
}

.stat-card{
padding:25px;
border-radius:15px;
color:white;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 5px 15px rgba(0,0,0,.1);
}

.stat-card h3{
font-size:30px;
margin:0;
}

.stat-card i{
font-size:45px;
opacity:.3;
}

.blue{background:linear-gradient(135deg,#0d6efd,#5c9eff);}
.green{background:linear-gradient(135deg,#198754,#48d18a);}
.orange{background:linear-gradient(135deg,#ff9800,#ffc107);}
.red{background:linear-gradient(135deg,#dc3545,#ff758f);}
.purple{background:linear-gradient(135deg,#6f42c1,#9c6cff);}
.dark{background:linear-gradient(135deg,#212529,#495057);}

.panel{
background:white;
padding:20px;
border-radius:15px;
margin-bottom:25px;
box-shadow:0 3px 12px rgba(0,0,0,.05);
}

.quick-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
gap:15px;
}

.quick-btn{
padding:20px;
background:#f8f9fa;
text-align:center;
border-radius:15px;
text-decoration:none;
color:#333;
transition:.3s;
}

.quick-btn:hover{
transform:translateY(-5px);
}

.quick-btn i{
display:block;
font-size:30px;
margin-bottom:10px;
color:#0d6efd;
}

.dashboard-row{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
margin-bottom:20px;
}

table{
width:100%;
border-collapse:collapse;
}

table th,
table td{
padding:12px;
border-bottom:1px solid #eee;
text-align:left;
}

@media(max-width:768px){
.dashboard-row{
grid-template-columns:1fr;
}
}
    </style>
</head>
<body>
    <?php include '../../admin/admin_sidebar.php'; ?>
<div class="main">

<div class="topbar">
    <button class="btn btn-primary d-lg-none sidebar-toggle"
onclick="toggleSidebar()">

<i class="fas fa-bars"></i>

</button>
    <h2>
        <i class="fas fa-graduation-cap"></i>
        Training Management Dashboard
    </h2>
</div>

<div class="stats-grid">

<div class="stat-card blue">
    <div>
        <h3><?= number_format($total_courses) ?></h3>
        <p>Courses</p>
    </div>
    <i class="fas fa-book"></i>
</div>

<div class="stat-card green">
    <div>
        <h3><?= number_format($total_trainers) ?></h3>
        <p>Trainers</p>
    </div>
    <i class="fas fa-user-tie"></i>
</div>

<div class="stat-card orange">
    <div>
        <h3><?= number_format($total_trainees) ?></h3>
        <p>Trainees</p>
    </div>
    <i class="fas fa-user-graduate"></i>
</div>

<div class="stat-card red">
    <div>
        <h3><?= number_format($total_certificates) ?></h3>
        <p>Certificates</p>
    </div>
    <i class="fas fa-certificate"></i>
</div>

<div class="stat-card purple">
    <div>
        <h3><?= number_format($total_enrollments) ?></h3>
        <p>Enrollments</p>
    </div>
    <i class="fas fa-user-plus"></i>
</div>

<div class="stat-card dark">
    <div>
        <h3>KES <?= number_format($total_revenue,2) ?></h3>
        <p>Revenue</p>
    </div>
    <i class="fas fa-money-bill-wave"></i>
</div>

</div>

<!-- QUICK ACTIONS -->

<div class="panel">

<h4>Quick Actions</h4>

<div class="quick-grid">

<a href="courses/create.php" class="quick-btn">
<i class="fas fa-book"></i>
<span>Add Course</span>
</a>

<a href="trainers/create.php" class="quick-btn">
<i class="fas fa-user-tie"></i>
<span>Add Trainer</span>
</a>

<a href="trainees/create.php" class="quick-btn">
<i class="fas fa-user-plus"></i>
<span>Add Trainee</span>
</a>

<a href="attendance/index.php" class="quick-btn">
<i class="fas fa-clipboard-check"></i>
<span>Attendance</span>
</a>

<a href="certificates/index.php" class="quick-btn">
<i class="fas fa-award"></i>
<span>Certificates</span>
</a>

<a href="reports/index.php" class="quick-btn">
<i class="fas fa-chart-bar"></i>
<span>Reports</span>
</a>

</div>

</div>

<div class="dashboard-row">

<!-- Upcoming Trainings -->

<div class="panel">

<h4>Upcoming Trainings</h4>

<table>

<tr>
<th>Course</th>
<th>Date</th>
<th>Venue</th>
</tr>

<?php
$schedules=mysqli_query($conn,"
SELECT schedules.*,courses.course_name
FROM schedules
LEFT JOIN courses ON courses.id=schedules.course_id
ORDER BY training_date ASC
LIMIT 10
");

while($row=mysqli_fetch_assoc($schedules)):
?>

<tr>
<td><?= $row['course_name'] ?></td>
<td><?= $row['training_date'] ?></td>
<td><?= $row['venue'] ?></td>
</tr>

<?php endwhile; ?>

</table>

</div>

<!-- Recent Trainees -->

<div class="panel">

<h4>Recent Trainees</h4>

<table>

<tr>
<th>Name</th>
<th>Phone</th>
<th>Status</th>
</tr>

<?php
$trainees=mysqli_query($conn,"
SELECT *
FROM trainees
ORDER BY id DESC
LIMIT 10
");

while($row=mysqli_fetch_assoc($trainees)):
?>

<tr>
<td><?= $row['full_name'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['status'] ?></td>
</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<!-- PAYMENTS -->

<div class="panel">

<h4>Recent Payments</h4>

<table>

<tr>
<th>Trainee</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php
$payments=mysqli_query($conn,"
SELECT training_payments.*,trainees.full_name
FROM training_payments
LEFT JOIN trainees
ON trainees.id=training_payments.trainee_id
ORDER BY training_payments.id DESC
LIMIT 10
");

while($row=mysqli_fetch_assoc($payments)):
?>

<tr>
<td><?= $row['full_name'] ?></td>
<td>KES <?= number_format($row['amount'],2) ?></td>
<td><?= $row['payment_date'] ?></td>
</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>