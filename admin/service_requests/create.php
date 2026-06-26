<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(!hasPermission('manage_services'))
{
    die("Access Denied");
}

$services = $conn->query("
SELECT *
FROM services
WHERE status='Active'
ORDER BY service_name ASC
");

$message = '';

if(isset($_POST['save_request']))
{

    $customer_name = trim($_POST['customer_name']);
    $customer_phone = trim($_POST['customer_phone']);
    $service_id = (int)$_POST['service_id'];
    $request_title = trim($_POST['request_title']);
    $request_description = trim($_POST['request_description']);
    $amount = (float)$_POST['amount'];
    $priority = $_POST['priority'];

    $stmt = $conn->prepare("
    INSERT INTO service_requests
    (
        customer_name,
        customer_phone,
        service_id,
        request_title,
        request_description,
        amount,
        priority
    )
    VALUES
    (
        ?,?,?,?,?,?,?
    )
    ");

    $stmt->bind_param(
        "ssissds",
        $customer_name,
        $customer_phone,
        $service_id,
        $request_title,
        $request_description,
        $amount,
        $priority
    );

    if($stmt->execute())
    {
        $_SESSION['success'] =
        "Service Request Created Successfully.";

        header("Location:index.php");
        exit;
    }
    else
    {
        $message =
        '<div class="alert alert-danger">
        Failed to create request.
        </div>';
    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Create Service Request</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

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
box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.card-header{
background:linear-gradient(135deg,#0d6efd,#4f8cff);
color:white;
}

.form-control,
.form-select{
height:50px;
border-radius:10px;
}

textarea.form-control{
height:auto;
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

<i class="fas fa-plus-circle text-primary"></i>

New Service Request

</h2>

<a href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<?= $message ?>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Create Request

</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Customer Name

</label>

<input
type="text"
name="customer_name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Customer Phone

</label>

<input
type="text"
name="customer_phone"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Service

</label>

<select
name="service_id"
class="form-select"
required>

<option value="">
Select Service
</option>

<?php while($service = $services->fetch_assoc()): ?>

<option value="<?= $service['id']; ?>">

<?= htmlspecialchars($service['service_name']); ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Request Title

</label>

<input
type="text"
name="request_title"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="request_description"
rows="5"
class="form-control"
required></textarea>

</div>

<div class="row">

<div class="col-md-4 mb-3">

<label class="form-label">

Amount (KES)

</label>

<input
type="number"
step="0.01"
name="amount"
class="form-control"
required>

</div>

<div class="col-md-4 mb-3">

<label class="form-label">

Priority

</label>

<select
name="priority"
class="form-select">

<option value="Low">
Low
</option>

<option value="Medium" selected>
Medium
</option>

<option value="High">
High
</option>

<option value="Urgent">
Urgent
</option>

</select>

</div>

<div class="col-md-4 mb-3">

<label class="form-label">
Status
</label>
<input
type="text"
class="form-control"
value="Pending"
readonly>

</div>

</div>

<button
type="submit"
name="save_request"
class="btn btn-primary">

<i class="fas fa-save"></i>

Save Request

</button>

</form>

</div>

</div>

</div>

</body>
</html>