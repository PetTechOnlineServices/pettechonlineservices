<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$query = mysqli_query($conn,"
SELECT
a.*,
t.full_name,
c.course_name
FROM attendance a

LEFT JOIN trainees t
ON t.id=a.trainee_id

LEFT JOIN schedules s
ON s.id=a.schedule_id

LEFT JOIN courses c
ON c.id=s.course_id

ORDER BY a.attendance_date DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
body{
font-family:Segoe UI;
background:#f4f6f9;
}
.card{
background:#fff;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
}
table{
width:100%;
border-collapse:collapse;
}
th,td{
padding:12px;
border-bottom:1px solid #eee;
}
.btn{
padding:8px 14px;
border-radius:6px;
text-decoration:none;
color:white;
}
.btn-primary{background:#0d6efd;}
.btn-success{background:#198754;}
.btn-danger{background:#dc3545;}
</style>
</head>
<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">
<div class="card">

<h2>
<i class="fas fa-check-circle"></i>
Attendance Records
</h2>

<p>
<a href="mark.php" class="btn btn-primary">
Mark Attendance
</a>

<a href="report.php" class="btn btn-success">
View Report
</a>
</p>

<table>

<tr>
<th>#</th>
<th>Date</th>
<th>Trainee</th>
<th>Course</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$n=1;
while($row=mysqli_fetch_assoc($query)):
?>

<tr>

<td><?= $n++ ?></td>

<td><?= $row['attendance_date'] ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= htmlspecialchars($row['course_name']) ?></td>

<td><?= $row['status'] ?></td>

<td>

<a href="view.php?id=<?= $row['id'] ?>"
class="btn btn-success">
View
</a>

<a href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger"
onclick="return confirm('Delete record?')">
Delete
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>