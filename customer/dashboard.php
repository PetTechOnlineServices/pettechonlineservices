<?php

require_once '../includes/config.php';
require_once '../includes/auth.php';

if($_SESSION['role_name'] != 'Customer')
{
    header("Location: ../auth/login.php");
    exit;
}

$customerName = $_SESSION['full_name'];

?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Customer Dashboard | PETTECH ONLINE</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

:root{
--primary:#0d6efd;
--dark:#1f2937;
--light:#f5f7fb;
}

body{
background:var(--light);
font-family:'Segoe UI',sans-serif;
}

.sidebar{
position:fixed;
left:0;
top:0;
width:250px;
height:100vh;
background:var(--dark);
overflow:auto;
}

.logo{
padding:20px;
text-align:center;
font-size:22px;
font-weight:bold;
color:white;
border-bottom:1px solid rgba(255,255,255,.1);
}

.sidebar a{
display:block;
padding:15px 20px;
color:#d1d5db;
text-decoration:none;
}

.sidebar a:hover{
background:#374151;
color:white;
}

.main{
margin-left:250px;
padding:20px;
}

.card-box{
border:none;
border-radius:15px;
padding:20px;
color:white;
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

.quick-btn{
height:120px;
border-radius:15px;
}

@media(max-width:991px){

.sidebar{
left:-250px;
transition:.3s;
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

<div class="sidebar" id="sidebar">

<div class="logo">
PETTECH ONLINE
</div>

<a href="dashboard.php">
<i class="fas fa-home"></i>
 Dashboard
</a>

<a href="profile.php">
<i class="fas fa-user"></i>
 My Profile
</a>

<a href="services.php">
<i class="fas fa-tools"></i>
 Request Service
</a>

<a href="requests.php">
<i class="fas fa-list"></i>
 My Requests
</a>

<a href="orders.php">
<i class="fas fa-shopping-cart"></i>
 My Orders
</a>

<a href="invoices.php">
<i class="fas fa-file-invoice"></i>
 Invoices
</a>

<a href="courses.php">
<i class="fas fa-graduation-cap"></i>
 Training
</a>

<a href="support.php">
<i class="fas fa-headset"></i>
 Support
</a>

<a href="../auth/logout.php">
<i class="fas fa-sign-out-alt"></i>
 Logout
</a>

</div>

<div class="main">

<div class="d-flex justify-content-between mb-4">

<button class="btn btn-primary d-lg-none"
onclick="toggleSidebar()">

<i class="fas fa-bars"></i>

</button>

<h4>
Welcome,
<?php echo $customerName; ?>
</h4>

</div>

<div class="row g-4">

<div class="col-md-3">

<div class="card-box bg1">

<h6>Orders</h6>

<h2 id="ordersCount">12</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg2">

<h6>Services</h6>

<h2 id="servicesCount">8</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg3">

<h6>Invoices</h6>

<h2 id="invoiceCount">5</h2>

</div>

</div>

<div class="col-md-3">

<div class="card-box bg4">

<h6>Courses</h6>

<h2 id="courseCount">3</h2>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-md-3 mb-3">

<a href="services.php"
class="btn btn-primary w-100 quick-btn">

<i class="fas fa-tools fa-2x mt-3"></i>

<br><br>

Request Service

</a>

</div>

<div class="col-md-3 mb-3">

<a href="orders.php"
class="btn btn-success w-100 quick-btn">

<i class="fas fa-shopping-cart fa-2x mt-3"></i>

<br><br>

My Orders

</a>

</div>

<div class="col-md-3 mb-3">

<a href="courses.php"
class="btn btn-warning w-100 quick-btn">

<i class="fas fa-graduation-cap fa-2x mt-3"></i>

<br><br>

Training

</a>

</div>

<div class="col-md-3 mb-3">

<a href="support.php"
class="btn btn-danger w-100 quick-btn">

<i class="fas fa-headset fa-2x mt-3"></i>

<br><br>

Support

</a>

</div>

</div>

<div class="card mt-4 border-0 shadow-sm">

<div class="card-header">

Recent Activities

</div>

<div class="card-body">

<table class="table table-hover">

<thead>

<tr>
<th>Date</th>
<th>Activity</th>
<th>Status</th>
</tr>

</thead>

<tbody>

<tr>
<td>15 Jun 2026</td>
<td>KRA Return Filing</td>
<td>
<span class="badge bg-success">
Completed
</span>
</td>
</tr>

<tr>
<td>14 Jun 2026</td>
<td>Website Design Request</td>
<td>
<span class="badge bg-warning">
In Progress
</span>
</td>
</tr>

<tr>
<td>13 Jun 2026</td>
<td>CV Writing Service</td>
<td>
<span class="badge bg-primary">
Submitted
</span>
</td>
</tr>

</tbody>

</table>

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

/*
Future AJAX refresh
*/

setInterval(function(){

console.log("Refreshing dashboard data...");

},10000);

</script>

</body>
</html>