<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
    !hasPermission('manage_services') &&
    !hasPermission('admin')
){
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

$total_services = $conn->query("
SELECT COUNT(*) total
FROM services
")->fetch_assoc()['total'];

$active_services = $conn->query("
SELECT COUNT(*) total
FROM services
WHERE status='Active'
")->fetch_assoc()['total'];

$inactive_services = $conn->query("
SELECT COUNT(*) total
FROM services
WHERE status='Inactive'
")->fetch_assoc()['total'];

$services = $conn->query("
SELECT *
FROM services
ORDER BY id DESC
");

 if(isset($_SESSION['success'])): ?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php unset($_SESSION['success']); endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert alert-danger">

<?= $_SESSION['error']; ?>

</div>

<?php unset($_SESSION['error']); endif; ?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Services Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fc;
font-family:'Segoe UI',sans-serif;
}

.main-content{
margin-left:260px;
padding:25px;
}

.page-title{
font-size:28px;
font-weight:700;
margin-bottom:25px;
}

.stat-card{
border:none;
border-radius:15px;
color:white;
padding:20px;
overflow:hidden;
position:relative;
}

.stat-card i{
font-size:45px;
opacity:.2;
position:absolute;
right:20px;
top:20px;
}

.bg1{
background:linear-gradient(45deg,#0d6efd,#4f8cff);
}

.bg2{
background:linear-gradient(45deg,#198754,#37c27c);
}

.bg3{
background:linear-gradient(45deg,#dc3545,#ff6b81);
}

.table-card{
background:white;
border-radius:15px;
padding:20px;
box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.service-image{
width:60px;
height:60px;
border-radius:10px;
object-fit:cover;
}

.badge-active{
background:#198754;
}

.badge-inactive{
background:#dc3545;
}

@media(max-width:991px){

.main-content{
margin-left:0;
padding:15px;
}

}

</style>

</head>

<body>

<?php include '../admin_sidebar.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="page-title">

<i class="fas fa-tools"></i>

Services Management

</h2>

<a href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

Add Service

</a>

</div>

<div class="row mb-4">

<div class="col-md-4 mb-3">

<div class="stat-card bg1">

<h5>Total Services</h5>

<h2>

<?= $total_services ?>

</h2>

<i class="fas fa-tools"></i>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="stat-card bg2">

<h5>Active Services</h5>

<h2>

<?= $active_services ?>

</h2>

<i class="fas fa-check-circle"></i>

</div>

</div>

<div class="col-md-4 mb-3">

<div class="stat-card bg3">

<h5>Inactive Services</h5>

<h2>

<?= $inactive_services ?>

</h2>

<i class="fas fa-times-circle"></i>

</div>

</div>

</div>

<div class="table-card">

<div class="d-flex justify-content-between mb-3">

<h4>All Services</h4>

<input
type="text"
id="searchInput"
class="form-control"
style="max-width:300px;"
placeholder="Search service...">

</div>

<div class="table-responsive">

<table
class="table table-hover align-middle"
id="serviceTable">

<thead class="table-primary">

<tr>

<th>ID</th>
<th>Image</th>
<th>Service</th>
<th>Category</th>
<th>Price</th>
<th>Status</th>
<th>Created</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row = $services->fetch_assoc()): ?>

<tr>

<td>

#<?= $row['id']; ?>

</td>

<td>

<?php if(!empty($row['image'])): ?>

<img
src="../../uploads/services/<?= $row['image']; ?>"
class="service-image">

<?php else: ?>

<img
src="../../assets/images/no-image.png"
class="service-image">

<?php endif; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['service_name']); ?>

</strong>

</td>

<td>

<?= htmlspecialchars($row['category']); ?>

</td>

<td>

KES <?= number_format($row['price'],2); ?>

</td>

<td>

<?php if($row['status']=='Active'): ?>

<span class="badge badge-active">

Active

</span>

<?php else: ?>

<span class="badge badge-inactive">

Inactive

</span>

<?php endif; ?>

</td>

<td>

<?= date(
'd M Y',
strtotime($row['created_at'])
); ?>

</td>

<td>

<a
href="view.php?id=<?= $row['id']; ?>"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

</a>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure you want to delete this service?');">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

document
.getElementById('searchInput')
.addEventListener('keyup',function(){

let value =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
'#serviceTable tbody tr'
);

rows.forEach(row=>{

row.style.display =
row.innerText
.toLowerCase()
.includes(value)

? ''

: 'none';

});

});

</script>

</body>
</html>