<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$search = $_GET['search'] ?? '';

$sql = "
SELECT *
FROM trainers
WHERE full_name LIKE '%$search%'
OR trainer_no LIKE '%$search%'
OR phone LIKE '%$search%'
OR specialization LIKE '%$search%'
ORDER BY id DESC
";

$result = mysqli_query($conn,$sql);

$total_trainers = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM trainers
")
)['total'];
?>

<?php if(isset($_SESSION['success'])): ?>
<div class="alert success"><?= $_SESSION['success']; ?></div>
<?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>
<div class="alert danger"><?= $_SESSION['error']; ?></div>
<?php unset($_SESSION['error']); ?>
<?php endif; ?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Trainers Management</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
cursor:pointer;
text-decoration:none;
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

.card{
background:#fff;
padding:20px;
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
background:linear-gradient(135deg,#198754,#42d392);
padding:20px;
border-radius:15px;
color:white;
}

.stat-card h3{
font-size:35px;
margin:0;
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
<div class="main">

<div class="page-header">

<h2>
<i class="fas fa-chalkboard-teacher"></i>
Trainers Management
</h2>

<a href="create.php" class="btn btn-primary">
<i class="fas fa-plus"></i>
Add Trainer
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

<div class="stat-card">

<h3><?= number_format($total_trainers) ?></h3>

<p>Total Trainers</p>

</div>

</div>

<div class="card">

<form method="GET" class="search-form">

<input
type="text"
name="search"
placeholder="Search trainer..."
value="<?= htmlspecialchars($search) ?>"
>

<button class="btn btn-success">
<i class="fas fa-search"></i>
Search
</button>

</form>

</div>

<div class="card">

<table>

<thead>

<tr>
<th>ID</th>
<th>Trainer No</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Specialization</th>
<th>Qualification</th>
<th>Action</th>
</tr>

</thead>

<tbody>

<?php if(mysqli_num_rows($result)>0): ?>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>

<td><?= $row['id'] ?></td>

<td><?= htmlspecialchars($row['trainer_no']) ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= htmlspecialchars($row['phone']) ?></td>

<td><?= htmlspecialchars($row['email']) ?></td>

<td><?= htmlspecialchars($row['specialization']) ?></td>

<td><?= htmlspecialchars($row['qualification']) ?></td>

<td class="action-btns">

<a
href="view.php?id=<?= $row['id'] ?>"
class="btn btn-success">
<i class="fas fa-eye"></i>
</a>

<a
href="edit.php?id=<?= $row['id'] ?>"
class="btn btn-warning">
<i class="fas fa-edit"></i>
</a>

<a
href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger"
onclick="return confirm('Delete this trainer?')">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="8" style="text-align:center;">
No trainers found.
</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</body>
</html>