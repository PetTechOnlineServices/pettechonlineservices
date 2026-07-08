<?php

require_once '../../config/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
    !hasPermission('services.view') &&
    !hasPermission('services.manage')
){
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| FETCH ASSIGNED REQUESTS
|--------------------------------------------------------------------------
*/

$sql = "

SELECT

sr.*,

c.full_name AS customer_name,
c.phone,

s.service_name,

u.full_name AS assigned_staff

FROM service_requests sr

LEFT JOIN customers c
ON sr.customer_id = c.id

LEFT JOIN services s
ON sr.service_id = s.id

LEFT JOIN users u
ON sr.assigned_to = u.id

WHERE sr.status IN('Assigned','In Progress')

ORDER BY sr.created_at DESC

";

$requests = $conn->query($sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Assigned Service Requests</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

<style>

.content{

margin-left:260px;
padding:25px;

}

.card{

border:none;
border-radius:18px;
box-shadow:0 5px 20px rgba(0,0,0,.08);

}

.card-header{

background:linear-gradient(
135deg,
#0d6efd,
#4f8cff);

color:white;
border-radius:18px 18px 0 0;

}

.table th{

background:#0d6efd;
color:white;
vertical-align:middle;

}

.table td{

vertical-align:middle;

}

.badge-priority{

padding:7px 12px;
font-size:12px;

}

.priority-low{

background:#6c757d;

}

.priority-medium{

background:#0d6efd;

}

.priority-high{

background:#fd7e14;

}

.priority-urgent{

background:#dc3545;

}

.status{

padding:7px 12px;
font-size:12px;

}

.status-assigned{

background:#0dcaf0;

}

.status-progress{

background:#198754;

}

.action-btn{

margin:2px;

}

.page-title{

font-weight:bold;

}

@media(max-width:991px){

.content{

margin-left:0;
padding:15px;

}

}

</style>

</head>

<body>

<?php include '../side_dashboard.php'; ?>

<?php include '../topbar.php'; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2 class="page-title">

<i class="fas fa-user-check text-primary"></i>

Assigned Service Requests

</h2>

<a
href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<?php

if(isset($_SESSION['success'])){

?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php

unset($_SESSION['success']);

}

?>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Assigned Requests

</h4>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover table-bordered">

<thead>

<tr>

<th>#</th>

<th>Customer</th>

<th>Service</th>

<th>Request</th>

<th>Assigned Staff</th>

<th>Priority</th>

<th>Status</th>

<th>Amount</th>

<th>Date</th>

<th width="170">

Actions

</th>

</tr>

</thead>

<tbody>
    <?php

if($requests && $requests->num_rows > 0):

while($row = $requests->fetch_assoc()):

$priorityClass = '';

switch($row['priority']){

    case 'Low':
        $priorityClass='bg-secondary';
    break;

    case 'Medium':
        $priorityClass='bg-primary';
    break;

    case 'High':
        $priorityClass='bg-warning text-dark';
    break;

    case 'Urgent':
        $priorityClass='bg-danger';
    break;

}

$statusClass='bg-info';

if($row['status']=='In Progress'){
    $statusClass='bg-success';
}

?>

<tr>

<td>

<strong>#<?= $row['id']; ?></strong>

</td>

<td>

<strong>

<?= htmlspecialchars($row['customer_name']); ?>

</strong>

<br>

<small class="text-muted">

<i class="fas fa-phone"></i>

<?= htmlspecialchars($row['phone']); ?>

</small>

</td>

<td>

<?= htmlspecialchars($row['service_name']); ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['request_title']); ?>

</strong>

<br>

<small class="text-muted">

<?= substr(strip_tags($row['request_description']),0,60); ?>

<?= strlen($row['request_description'])>60 ? '...' : ''; ?>

</small>

</td>

<td>

<i class="fas fa-user text-primary"></i>

<?= htmlspecialchars($row['assigned_staff']); ?>

</td>

<td>

<span class="badge <?= $priorityClass; ?>">

<?= $row['priority']; ?>

</span>

</td>

<td>

<span class="badge <?= $statusClass; ?>">

<?= $row['status']; ?>

</span>

</td>

<td>

<strong>

KES <?= number_format($row['amount'],2); ?>

</strong>

</td>

<td>

<?= date('d M Y',strtotime($row['created_at'])); ?>

<br>

<small class="text-muted">

<?= date('h:i A',strtotime($row['created_at'])); ?>

</small>

</td>

<td>

<a

href="view.php?id=<?= $row['id']; ?>"

class="btn btn-info btn-sm action-btn"

title="View">

<i class="fas fa-eye"></i>

</a>

<a

href="complete.php?id=<?= $row['id']; ?>"

class="btn btn-success btn-sm action-btn"

title="Complete">

<i class="fas fa-check-circle"></i>

</a>

<a

href="edit.php?id=<?= $row['id']; ?>"

class="btn btn-warning btn-sm action-btn"

title="Edit">

<i class="fas fa-edit"></i>

</a>

</td>

</tr>

<?php

endwhile;

else:

?>

<tr>

<td colspan="10" class="text-center py-5">

<i class="fas fa-inbox fa-4x text-muted mb-3"></i>

<h5 class="text-muted">

No Assigned Service Requests Found

</h5>

<a href="index.php"

class="btn btn-primary mt-3">

<i class="fas fa-arrow-left"></i>

Back to Requests

</a>

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<script>

document.addEventListener("DOMContentLoaded",function(){

const alerts=document.querySelectorAll(".alert");

alerts.forEach(function(alert){

setTimeout(function(){

alert.style.transition=".5s";

alert.style.opacity="0";

setTimeout(function(){

alert.remove();

},500);

},4000);

});

});

</script>

</body>

</html>