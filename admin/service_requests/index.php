<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(!hasPermission('manage_services'))
{
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| STATISTICS
|--------------------------------------------------------------------------
*/

$pending = $conn->query("
SELECT COUNT(*) total
FROM service_requests
WHERE status='Pending'
")->fetch_assoc()['total'];

$assigned = $conn->query("
SELECT COUNT(*) total
FROM service_requests
WHERE status='Assigned'
")->fetch_assoc()['total'];

$progress = $conn->query("
SELECT COUNT(*) total
FROM service_requests
WHERE status='In Progress'
")->fetch_assoc()['total'];

$completed = $conn->query("
SELECT COUNT(*) total
FROM service_requests
WHERE status='Completed'
")->fetch_assoc()['total'];

$requests = $conn->query("
SELECT
sr.*,
s.service_name
FROM service_requests sr
LEFT JOIN services s
ON sr.service_id=s.id
ORDER BY sr.id DESC
");

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Service Requests</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
background:#f5f7fb;
font-family:'Segoe UI',sans-serif;
}

.main-content{
margin-left:260px;
padding:25px;
}

.stat-card{
border:none;
border-radius:15px;
padding:20px;
color:white;
position:relative;
overflow:hidden;
}

.stat-card i{
position:absolute;
right:20px;
top:15px;
font-size:40px;
opacity:.2;
}

.bg1{
background:linear-gradient(45deg,#0d6efd,#4f8cff);
}

.bg2{
background:linear-gradient(45deg,#ffc107,#ffda6a);
color:black;
}

.bg3{
background:linear-gradient(45deg,#198754,#37c27c);
}

.bg4{
background:linear-gradient(45deg,#6f42c1,#9c6bff);
}

.table-card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.badge-pending{
background:#ffc107;
color:black;
}

.badge-assigned{
background:#0dcaf0;
}

.badge-progress{
background:#0d6efd;
}

.badge-completed{
background:#198754;
}

.badge-cancelled{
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

<h2>

<i class="fas fa-tools"></i>

Service Requests

</h2>

<a href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

New Request

</a>

</div>

<div class="row mb-4">

<div class="col-md-3 mb-3">

<div class="stat-card bg1">

<h6>Pending</h6>

<h2><?= $pending ?></h2>

<i class="fas fa-clock"></i>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="stat-card bg2">

<h6>Assigned</h6>

<h2><?= $assigned ?></h2>

<i class="fas fa-user-check"></i>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="stat-card bg4">

<h6>In Progress</h6>

<h2><?= $progress ?></h2>

<i class="fas fa-spinner"></i>

</div>

</div>

<div class="col-md-3 mb-3">

<div class="stat-card bg3">

<h6>Completed</h6>

<h2><?= $completed ?></h2>

<i class="fas fa-check-circle"></i>

</div>

</div>

</div>

<div class="table-card">

<div class="d-flex justify-content-between mb-3">

<h4>All Requests</h4>

<input
type="text"
id="search"
class="form-control"
style="max-width:300px;"
placeholder="Search Request">

</div>

<div class="table-responsive">

<table
class="table table-hover align-middle"
id="requestTable">

<thead class="table-primary">

<tr>

<th>ID</th>
<th>Customer</th>
<th>Phone</th>
<th>Service</th>
<th>Title</th>
<th>Amount</th>
<th>Priority</th>
<th>Status</th>
<th>Date</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row=$requests->fetch_assoc()): ?>

<tr>

<td>#<?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['customer_name']  ?? 'N/A') ; ?></td>

<td><?= htmlspecialchars($row['customer_phone']  ?? 'N/A'); ?></td>

<td><?= htmlspecialchars($row['service_name']  ?? 'N/A'); ?></td>

<td><?= htmlspecialchars($row['request_title']  ?? 'N/A'); ?></td>

<td>KES <?= number_format($row['amount'],2); ?></td>

<td>

<span class="badge bg-dark">

<?= $row['priority']  ?? 'N/A'; ?>

</span>

</td>

<td>

<?php

$status = $row['status'];

$class = '';

if($status=='Pending') $class='badge-pending';
if($status=='Assigned') $class='badge-assigned';
if($status=='In Progress') $class='badge-progress';
if($status=='Completed') $class='badge-completed';
if($status=='Cancelled') $class='badge-cancelled';

?>

<span class="badge <?= $class; ?>">

<?= $status; ?>

</span>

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
href="assign.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-user-plus"></i>

</a>

<a
href="complete.php?id=<?= $row['id']; ?>"
class="btn btn-success btn-sm">

<i class="fas fa-check"></i>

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
.getElementById('search')
.addEventListener('keyup',function(){

let value =
this.value.toLowerCase();

document
.querySelectorAll('#requestTable tbody tr')
.forEach(function(row){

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