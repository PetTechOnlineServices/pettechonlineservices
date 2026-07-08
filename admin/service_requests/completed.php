<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if (
    !hasPermission('services.view') &&
    !hasPermission('services.manage')
) {
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| GET COMPLETED SERVICE REQUESTS
|--------------------------------------------------------------------------
*/

$sql = "

SELECT

sr.*,

c.full_name,
c.phone,
c.email,

s.service_name,

CONCAT(u.first_name,' ',u.last_name) AS assigned_staff

FROM service_requests sr

LEFT JOIN customers c
ON sr.customer_id = c.id

LEFT JOIN services s
ON sr.service_id = s.id

LEFT JOIN users u
ON sr.assigned_to = u.id

WHERE sr.status='Completed'

ORDER BY sr.completed_at DESC

";

$requests = $conn->query($sql);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<title>Completed Service Requests</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

<style>

body{

background:#f5f7fb;

}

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

background:linear-gradient(135deg,#198754,#20c997);

color:white;

border-radius:18px 18px 0 0;

}

.table th{

background:#198754;

color:white;

vertical-align:middle;

}

.table td{

vertical-align:middle;

}

.badge-priority{

font-size:12px;

padding:6px 12px;

}

.note{

max-width:260px;

white-space:normal;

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

<?php include '../admin_sidebar.php'; ?>

<?php include '../topbar.php'; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-check-double text-success"></i>

Completed Service Requests

</h2>

<div>

<a
href="assigned.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Assigned

</a>

<a
href="index.php"
class="btn btn-primary">

<i class="fas fa-list"></i>

All Requests

</a>

</div>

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

Completed Requests History

</h4>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover table-bordered align-middle">

<thead>

<tr>

<th>#</th>

<th>Customer</th>

<th>Service</th>

<th>Request</th>

<th>Staff</th>

<th>Priority</th>

<th>Amount</th>

<th>Completed</th>

<th>Notes</th>

<th width="180">

Actions

</th>

</tr>

</thead>

<tbody>
    <?php if($requests && $requests->num_rows > 0): ?>

<?php while($row = $requests->fetch_assoc()): ?>

<?php

$priorityClass = "bg-primary";

switch($row['priority']){

    case "Low":
        $priorityClass = "bg-secondary";
        break;

    case "Medium":
        $priorityClass = "bg-primary";
        break;

    case "High":
        $priorityClass = "bg-warning text-dark";
        break;

    case "Urgent":
        $priorityClass = "bg-danger";
        break;

}

?>

<tr>

<td>

<strong>#<?= $row['id']; ?></strong>

</td>

<td>

<strong>

<?= htmlspecialchars($row['full_name'] ?? 'Unknown Customer'); ?>

</strong>

<br>

<small class="text-muted">

<i class="fas fa-phone"></i>

<?= htmlspecialchars($row['phone'] ?? 'N/A'); ?>

</small>

<?php if(!empty($row['email'])): ?>

<br>

<small class="text-muted">

<i class="fas fa-envelope"></i>

<?= htmlspecialchars($row['email']); ?>

</small>

<?php endif; ?>

</td>

<td>

<?= htmlspecialchars($row['service_name'] ?? 'N/A'); ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['request_title'] ?? ''); ?>

</strong>

<br>

<small class="text-muted">

<?= htmlspecialchars(substr($row['request_description'] ?? '',0,60)); ?>

<?= strlen($row['request_description'] ?? '') > 60 ? '...' : ''; ?>

</small>

</td>

<td>

<?= htmlspecialchars($row['assigned_staff'] ?? 'Not Assigned'); ?>

</td>

<td>

<span class="badge <?= $priorityClass; ?>">

<?= htmlspecialchars($row['priority'] ?? 'Medium'); ?>

</span>

</td>

<td>

<strong>

KES <?= number_format((float)($row['amount'] ?? 0),2); ?>

</strong>

</td>

<td>

<?= !empty($row['completed_at']) ? date('d M Y', strtotime($row['completed_at'])) : '-'; ?>

<br>

<small class="text-muted">

<?= !empty($row['completed_at']) ? date('h:i A', strtotime($row['completed_at'])) : ''; ?>

</small>

</td>

<td class="note">

<?= nl2br(htmlspecialchars($row['completion_notes'] ?? 'No completion notes.')); ?>

</td>

<td>

<a
href="view.php?id=<?= $row['id']; ?>"
class="btn btn-info btn-sm mb-1"
title="View">

<i class="fas fa-eye"></i>

</a>

<a
href="print.php?id=<?= $row['id']; ?>"
class="btn btn-success btn-sm mb-1"
target="_blank"
title="Print">

<i class="fas fa-print"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this completed service request?');"
title="Delete">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="10" class="text-center py-5">

<i class="fas fa-inbox fa-4x text-muted mb-3"></i>

<h5 class="text-muted">

No Completed Service Requests Found

</h5>

<p class="text-muted">

Completed service requests will appear here.

</p>

<a
href="assigned.php"
class="btn btn-primary">

<i class="fas fa-arrow-left"></i>

Go to Assigned Requests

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

document.addEventListener("DOMContentLoaded", function () {

    const alerts = document.querySelectorAll(".alert");

    alerts.forEach(function(alert){

        setTimeout(function(){

            alert.style.transition = "0.5s";
            alert.style.opacity = "0";

            setTimeout(function(){

                alert.remove();

            },500);

        },4000);

    });

});

</script>

</body>

</html>