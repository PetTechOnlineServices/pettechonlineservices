<?php

require_once '../includes/config.php';
require_once '../includes/auth.php';

if($_SESSION['role_name'] != 'Staff')
{
    header("Location: ../auth/login.php");
    exit;
}

$adminName = $_SESSION['full_name'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard | PETTECH ONLINE</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

:root{
--primary:#0d6efd;
--dark:#111827;
--light:#f5f7fb;
--success:#198754;
--warning:#ffc107;
--danger:#dc3545;
}

body{
background:var(--light);
font-family:'Segoe UI',sans-serif;
}

.sidebar{
position:fixed;
left:0;
top:0;
width:260px;
height:100vh;
background:var(--dark);
overflow-y:auto;
z-index:1000;
}

.logo{
padding:20px;
color:white;
font-size:24px;
font-weight:bold;
text-align:center;
border-bottom:1px solid rgba(255,255,255,.1);
}

.sidebar a{
display:block;
padding:15px 20px;
color:#d1d5db;
text-decoration:none;
transition:.3s;
}

.sidebar a:hover{
background:#1f2937;
color:white;
padding-left:30px;
}

.sidebar a i{
width:25px;
}

.main{
margin-left:260px;
padding:20px;
}

.topbar{
background:white;
padding:15px 25px;
border-radius:12px;
box-shadow:0 3px 10px rgba(0,0,0,.05);
margin-bottom:20px;
}

.card-box{
border:none;
border-radius:15px;
color:white;
padding:20px;
}

.bg1{
background:linear-gradient(45deg,#0d6efd,#4f8cff);
}

.bg2{
background:linear-gradient(45deg,#198754,#37c27c);
}

.bg3{
background:linear-gradient(45deg,#ffc107,#ffda6a);
color:black;
}

.bg4{
background:linear-gradient(45deg,#dc3545,#ff6b81);
}

.stat-icon{
font-size:40px;
opacity:.3;
float:right;
}

.table-card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.05);
}

.quick-btn{
height:120px;
border:none;
border-radius:15px;
transition:.3s;
}

.quick-btn:hover{
transform:translateY(-5px);
}

@media(max-width:991px){

.sidebar{
left:-260px;
}

.sidebar.active{
left:0;
}

.main{
margin-left:0;
}

}

</style>

</head>

<body>
    <?php
if($_SESSION['role_name'] == 'Staff')
{
    include '../admin/admin_sidebar.php';
}
else if($_SESSION['role_name'] == 'Customer')
{
    include '../includes/customer_sidebar.php';
}
?>
<!-- MAIN -->

<div class="main">

<!-- TOPBAR -->

<div class="topbar d-flex justify-content-between align-items-center">

<div>

<button
class="btn btn-primary d-lg-none"
onclick="toggleSidebar()">

<i class="fas fa-bars"></i>

</button>

</div>

<div>

Welcome,
<strong>

<?php echo $adminName; ?>

</strong>

</div>

</div>

<!-- STATISTICS -->

<div class="row g-4">

<div class="col-md-3">

<div class="card-box bg1">

<h6>Total Customers</h6>

<h2>1,254</h2>

<i class="fas fa-users stat-icon"></i>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg2">

<h6>Total Revenue</h6>

<h2>KES 250K</h2>

<i class="fas fa-money-bill stat-icon"></i>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg3">

<h6>Projects</h6>

<h2>85</h2>

<i class="fas fa-briefcase stat-icon"></i>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg4">

<h6>Services</h6>

<h2>120</h2>

<i class="fas fa-cogs stat-icon"></i>

</div>

</div>

</div>

<!-- QUICK ACTIONS -->

<div class="row mt-4">

<div class="col-md-3 mb-3">

<button class="btn btn-primary w-100 quick-btn">

<i class="fas fa-user-plus fa-2x"></i>

<br><br>

Add User

</button>

</div>

<div class="col-md-3 mb-3">

<button class="btn btn-success w-100 quick-btn">

<i class="fas fa-plus-circle fa-2x"></i>

<br><br>

Add Product

</button>

</div>

<div class="col-md-3 mb-3">

<button class="btn btn-warning w-100 quick-btn">

<i class="fas fa-file-invoice fa-2x"></i>

<br><br>

Create Invoice

</button>

</div>

<div class="col-md-3 mb-3">

<button class="btn btn-danger w-100 quick-btn">

<i class="fas fa-chart-bar fa-2x"></i>

<br><br>

View Reports

</button>

</div>

</div>

<!-- RECENT USERS -->

<div class="row mt-4">

<div class="col-lg-8">

<div class="table-card">

<h4 class="mb-4">

Recent Customers

</h4>

<div class="table-responsive">

<table class="table table-hover">

<thead>

<tr>

<th>Name</th>
<th>Email</th>
<th>Status</th>

</tr>

</thead>

<tbody>

<tr>
<td>John Doe</td>
<td>john@gmail.com</td>
<td>
<span class="badge bg-success">
Active
</span>
</td>
</tr>

<tr>
<td>Jane Doe</td>
<td>jane@gmail.com</td>
<td>
<span class="badge bg-success">
Active
</span>
</td>
</tr>

<tr>
<td>Mark Kim</td>
<td>mark@gmail.com</td>
<td>
<span class="badge bg-warning">
Pending
</span>
</td>
</tr>

</tbody>

</table>

</div>

</div>

</div>

<div class="col-lg-4">

<div class="table-card">

<h4>

System Overview

</h4>

<hr>

<p>
Products:
<strong>450</strong>
</p>

<p>
Orders:
<strong>320</strong>
</p>

<p>
Services:
<strong>120</strong>
</p>

<p>
Students:
<strong>250</strong>
</p>

<p>
Revenue:
<strong>KES 250,000</strong>
</p>

</div>

</div>

</div>

</div>

<script>

function toggleSidebar()
{
document
.getElementById('sidebar')
.classList.toggle('active');
}

</script>

</body>

</html>