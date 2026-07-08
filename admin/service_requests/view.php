<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(!hasPermission('manage_services'))
{
    die("Access Denied");
}

if(!isset($_GET['id']))
{
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];
$stmt = $conn->prepare("
SELECT

sr.*,
s.service_name,
u.first_name AS assigned_staff,

u.last_name AS assigned_staff

FROM service_requests sr

LEFT JOIN services s
ON sr.service_id=s.id

LEFT JOIN users u
ON sr.assigned_to=u.id

WHERE sr.id=?
");
$stmt->bind_param("i", $id);
$stmt->execute();

$request = $stmt->get_result()->fetch_assoc();

if(!$request)
{
    die("Service Request Not Found");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>View Service Request</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
    font-family:'Segoe UI',sans-serif;
}

.main-content{
    margin-left:260px;
    padding:25px;
}

.card{
    border:none;
    border-radius:18px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.card-header{
    background:linear-gradient(135deg,#0d6efd,#4f8cff);
    color:white;
    border:none;
}

.info-box{
    background:#fff;
    border-left:4px solid #0d6efd;
    padding:15px;
    margin-bottom:15px;
    border-radius:10px;
}

.label{
    color:#6c757d;
    font-size:14px;
    font-weight:600;
}

.value{
    font-size:16px;
    font-weight:500;
}

.status{
    padding:6px 12px;
    border-radius:20px;
    color:white;
    font-size:13px;
}

.pending{
    background:#ffc107;
    color:black;
}

.assigned{
    background:#0dcaf0;
}

.progress{
    background:#0d6efd;
}

.completed{
    background:#198754;
}

.cancelled{
    background:#dc3545;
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

.badge-pill{
    color:white;
    padding:6px 12px;
    border-radius:20px;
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

<?php include '../admin_sidebar.php';
include '../topbar.php'
?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-eye text-primary"></i>

Service Request Details

</h2>

<div>

<a
href="assign.php?id=<?= $request['id']; ?>"
class="btn btn-warning">

<i class="fas fa-user-plus"></i>

Assign

</a>

<a
href="complete.php?id=<?= $request['id']; ?>"
class="btn btn-success">

<i class="fas fa-check"></i>

Complete

</a>

<a
href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

</div>

<div class="card">

<div class="card-header">

<h3 class="mb-0">

<?= htmlspecialchars($request['request_title']); ?>

</h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">

<div class="info-box">

<div class="label">
Request ID
</div>

<div class="value">
#<?= $request['id']; ?>
</div>

</div>

<div class="info-box">

<div class="label">
Customer Name
</div>

<div class="value">
<?= htmlspecialchars($request['customer_name']); ?>
</div>

</div>

<div class="info-box">

<div class="label">
Customer Phone
</div>

<div class="value">
<?= htmlspecialchars($request['customer_phone']); ?>
</div>

</div>

<div class="info-box">

<div class="label">
Requested Service
</div>

<div class="value">
<?= htmlspecialchars($request['service_name']); ?>
</div>

</div>

</div>

<div class="col-md-6">

<div class="info-box">

<div class="label">
Amount
</div>

<div class="value">
KES <?= number_format($request['amount'],2); ?>
</div>

</div>

<div class="info-box">

<div class="label">
Priority
</div>

<div class="value">

<?php

$priorityClass = '';

switch($request['priority']){

case 'Low':
$priorityClass = 'priority-low';
break;

case 'Medium':
$priorityClass = 'priority-medium';
break;

case 'High':
$priorityClass = 'priority-high';
break;

case 'Urgent':
$priorityClass = 'priority-urgent';
break;

}

?>

<span class="badge-pill <?= $priorityClass; ?>">

<?= $request['priority']; ?>

</span>

</div>

</div>

<div class="info-box">

<div class="label">
Status
</div>

<div class="value">

<?php

$statusClass = '';

switch($request['status']){

case 'Pending':
$statusClass = 'pending';
break;

case 'Assigned':
$statusClass = 'assigned';
break;

case 'In Progress':
$statusClass = 'progress';
break;

case 'Completed':
$statusClass = 'completed';
break;

case 'Cancelled':
$statusClass = 'cancelled';
break;

}

?>

<span class="status <?= $statusClass; ?>">

<?= $request['status']; ?>

</span>

</div>

</div>

<div class="info-box">

<div class="label">
Date Created
</div>

<div class="value">

<?= date(
'd M Y h:i A',
strtotime($request['created_at'])
); ?>

</div>

</div>

</div>

</div>

<hr>

<h5>

<i class="fas fa-align-left"></i>

Request Description

</h5>

<div class="info-box">

<?= nl2br(htmlspecialchars($request['request_description'])); ?>

</div>
<div class="info-box">

<div class="label">
Assigned Staff
</div>

<div class="value">

<?= !empty($request['assigned_staff'])
? htmlspecialchars($request['assigned_staff'])
: 'Not Assigned'; ?>

</div>

</div>
</div>

</div>


</body>
</html>