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
SELECT *
FROM services
WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$service = $stmt->get_result()->fetch_assoc();

if(!$service)
{
    die("Service not found");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>View Service</title>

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

.card{
    border:none;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.card-header{
    background:linear-gradient(135deg,#0d6efd,#4f8cff);
    color:white;
    padding:20px;
}

.service-image{
    width:100%;
    max-height:400px;
    object-fit:cover;
    border-radius:15px;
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
    font-weight:600;
    margin-bottom:5px;
}

.value{
    font-size:16px;
    font-weight:500;
}

.status-active{
    background:#198754;
    color:white;
    padding:6px 12px;
    border-radius:20px;
}

.status-inactive{
    background:#dc3545;
    color:white;
    padding:6px 12px;
    border-radius:20px;
}

.description-box{
    background:#fff;
    padding:20px;
    border-radius:15px;
    line-height:1.8;
    box-shadow:0 2px 10px rgba(0,0,0,.05);
}

.action-btns a{
    margin-right:8px;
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

<i class="fas fa-eye text-primary"></i>

Service Details

</h2>

<div class="action-btns">

<a
href="edit.php?id=<?= $service['id']; ?>"
class="btn btn-warning">

<i class="fas fa-edit"></i>
Edit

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

<?= htmlspecialchars($service['service_name']); ?>

</h3>

</div>

<div class="card-body">

<div class="row">

<div class="col-lg-5 mb-4">

<?php if(!empty($service['image'])): ?>

<img
src="../../uploads/services/<?= htmlspecialchars($service['image']); ?>"
class="service-image"
alt="Service Image">

<?php else: ?>

<img
src="https://via.placeholder.com/600x400?text=No+Image"
class="service-image"
alt="No Image">

<?php endif; ?>

</div>

<div class="col-lg-7">

<div class="info-box">

<div class="label">
Service ID
</div>

<div class="value">
#<?= $service['id']; ?>
</div>

</div>

<div class="info-box">

<div class="label">
Service Name
</div>

<div class="value">
<?= htmlspecialchars($service['service_name']); ?>
</div>

</div>

<div class="info-box">

<div class="label">
Category
</div>

<div class="value">
<?= htmlspecialchars($service['category']); ?>
</div>

</div>

<div class="info-box">

<div class="label">
Price
</div>

<div class="value">
KES <?= number_format($service['price'],2); ?>
</div>

</div>

<div class="info-box">

<div class="label">
Status
</div>

<div class="value">

<?php if($service['status']=='Active'): ?>

<span class="status-active">
Active
</span>

<?php else: ?>

<span class="status-inactive">
Inactive
</span>

<?php endif; ?>

</div>

</div>

<div class="info-box">

<div class="label">
Created On
</div>

<div class="value">

<?= date('d M Y h:i A', strtotime($service['created_at'])); ?>

</div>

</div>

</div>

</div>

<hr>

<h4 class="mb-3">

<i class="fas fa-align-left"></i>

Description

</h4>

<div class="description-box">

<?= nl2br(htmlspecialchars($service['description'])); ?>

</div>

</div>

</div>

</div>

</body>
</html>