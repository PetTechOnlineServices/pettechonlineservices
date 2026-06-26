<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$search = $_GET['search'] ?? '';

$result = mysqli_query($conn,"
SELECT *
FROM trainees
WHERE full_name LIKE '%$search%'
OR trainee_no LIKE '%$search%'
OR phone LIKE '%$search%'
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Trainees</title>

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
.alert{
    padding:15px;
    margin-bottom:15px;
    border-radius:8px;
}

.success{
    background:#d1e7dd;
    color:#0f5132;
}

.danger{
    background:#f8d7da;
    color:#842029;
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

<h2><i class="fas fa-user-graduate"></i> Trainees</h2>

<a href="create.php" class="btn primary">Add Trainee</a>

<div class="card search">
<form method="GET">
<input type="text" name="search" placeholder="Search trainee...">
<button class="btn success">Search</button>
</form>
</div>

<div class="card">

<table>

<tr>
<th>No</th>
<th>Trainee No</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['trainee_no'] ?></td>
<td><?= $row['full_name'] ?></td>
<td><?= $row['phone'] ?></td>
<td><?= $row['email'] ?></td>

<td>

<a href="view.php?id=<?= $row['id'] ?>" class="btn success">View</a>
<a href="edit.php?id=<?= $row['id'] ?>" class="btn warning">Edit</a>
<a href="delete.php?id=<?= $row['id'] ?>" class="btn danger"
onclick="return confirm('Delete trainee?')">Delete</a>

<a href="enroll.php?id=<?= $row['id'] ?>" class="btn primary">Enroll</a>

</td>
</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>