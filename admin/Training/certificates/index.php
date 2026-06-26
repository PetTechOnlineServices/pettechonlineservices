<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$query = mysqli_query($conn,"
SELECT
c.*,
t.full_name,
t.trainee_no,
co.course_name

FROM certificates c

LEFT JOIN trainees t
ON t.id = c.trainee_id

LEFT JOIN courses co
ON co.id = c.course_id

ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Certificates</title>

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
    background:#fff;
    padding:20px;
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.btn{
    padding:10px 15px;
    border:none;
    border-radius:8px;
    text-decoration:none;
    cursor:pointer;
    display:inline-block;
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
    background:#e7f1ff;
    color:#0d6efd;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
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

table{
    display:block;
    overflow-x:auto;
}

.page-header{
    flex-direction:column;
    gap:10px;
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
<i class="fas fa-certificate"></i>
Certificates
</h2>

<a href="create.php" class="btn btn-primary">
<i class="fas fa-plus"></i>
Generate Certificate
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

<div class="card">

<table>

<tr>
    <th>#</th>
    <th>Certificate No</th>
    <th>Trainee No</th>
    <th>Trainee Name</th>
    <th>Course</th>
    <th>Issue Date</th>
    <th>Actions</th>
</tr>

<?php
$n = 1;

while($row = mysqli_fetch_assoc($query)):
?>

<tr>

<td><?= $n++ ?></td>

<td>
<span class="badge">
<?= htmlspecialchars($row['certificate_no']) ?>
</span>
</td>

<td><?= htmlspecialchars($row['trainee_no']) ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= htmlspecialchars($row['course_name']) ?></td>

<td>
<?= date('d M Y', strtotime($row['issue_date'])) ?>
</td>

<td>

<a href="view.php?id=<?= $row['id'] ?>"
class="btn btn-success">
<i class="fas fa-eye"></i>
</a>

<a href="print.php?id=<?= $row['id'] ?>"
class="btn btn-warning"
target="_blank">
<i class="fas fa-print"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger"
onclick="return confirm('Delete this certificate?');">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php endwhile; ?>

<?php if(mysqli_num_rows($query)==0): ?>

<tr>
<td colspan="7" style="text-align:center;">
No certificates found.
</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>
</div>

</body>
</html>