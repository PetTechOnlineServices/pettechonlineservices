<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$search = $_GET['search'] ?? '';

$sql = "
SELECT *
FROM courses
WHERE course_name LIKE '%$search%'
OR course_code LIKE '%$search%'
ORDER BY id DESC
";

$result = mysqli_query($conn, $sql);

$total_courses = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM courses")
)['total'];

$active_courses = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM courses WHERE status='Active'")
)['total'];

$inactive_courses = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) total FROM courses WHERE status='Inactive'")
)['total'];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Courses Management</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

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
font-size:14px;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.btn-success{
background:#198754;
color:white;
}

.btn-danger{
background:#dc3545;
color:white;
}

.btn-warning{
background:#ffc107;
color:black;
}

.stats{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:20px;
margin-bottom:20px;
}

.card{
padding:20px;
border-radius:15px;
color:white;
}

.card h3{
margin:0;
font-size:30px;
}

.card p{
margin-top:8px;
}

.blue{
background:linear-gradient(135deg,#0d6efd,#5c9eff);
}

.green{
background:linear-gradient(135deg,#198754,#42d392);
}

.red{
background:linear-gradient(135deg,#dc3545,#ff758f);
}

.search-box{
background:white;
padding:15px;
border-radius:15px;
margin-bottom:20px;
}

.search-box form{
display:flex;
gap:10px;
}

.search-box input{
flex:1;
padding:10px;
border:1px solid #ddd;
border-radius:8px;
}

.table-card{
background:white;
padding:20px;
border-radius:15px;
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

.status-active{
color:green;
font-weight:bold;
}

.status-inactive{
color:red;
font-weight:bold;
}

.action-btns a{
margin-right:5px;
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

.search-box form{
flex-direction:column;
}

}
</style>

</head>
<body>
  <?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">

<div class="page-header">
    <h2>
        <i class="fas fa-book"></i>
        Courses Management
    </h2>

    <a href="create.php" class="btn btn-primary">
        <i class="fas fa-plus"></i>
        Add Course
    </a>
</div>

<!-- Statistics -->

<div class="stats">

<div class="card blue">
    <h3><?= $total_courses ?></h3>
    <p>Total Courses</p>
</div>

<div class="card green">
    <h3><?= $active_courses ?></h3>
    <p>Active Courses</p>
</div>

<div class="card red">
    <h3><?= $inactive_courses ?></h3>
    <p>Inactive Courses</p>
</div>

</div>

<!-- Search -->

<div class="search-box">

<form method="GET">

<input
type="text"
name="search"
placeholder="Search course code or name..."
value="<?= htmlspecialchars($search) ?>"
>

<button class="btn btn-success">
    <i class="fas fa-search"></i>
    Search
</button>

</form>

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

<!-- Table -->

<div class="table-card">

<table>

<thead>
<tr>
<th>ID</th>
<th>Code</th>
<th>Course Name</th>
<th>Duration</th>
<th>Fees</th>
<th>Status</th>
<th>Created</th>
<th>Action</th>
</tr>
</thead>

<tbody>

<?php if(mysqli_num_rows($result) > 0): ?>

<?php while($row = mysqli_fetch_assoc($result)): ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= htmlspecialchars($row['course_code']) ?></td>

<td><?= htmlspecialchars($row['course_name']) ?></td>

<td><?= htmlspecialchars($row['duration']) ?></td>

<td>
KES <?= number_format($row['fees'],2) ?>
</td>

<td>

<?php if($row['status']=='Active'): ?>

<span class="status-active">
Active
</span>

<?php else: ?>

<span class="status-inactive">
Inactive
</span>

<?php endif; ?>

</td>

<td>
<?= date('d M Y', strtotime($row['created_at'])) ?>
</td>

<td class="action-btns">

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
onclick="return confirm('Delete this course?')">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
<td colspan="8" style="text-align:center;">
No courses found.
</td>
</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>