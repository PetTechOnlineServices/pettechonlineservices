<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if (
    !hasPermission('services.manage') &&
    !hasPermission('services.complete')
) {
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| Validate Request ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    $_SESSION['error'] = "Invalid Service Request.";

    header("Location: assigned.php");
    exit();
}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| Fetch Request Details
|--------------------------------------------------------------------------
*/

$sql = "

SELECT

sr.*,

c.full_name AS customer_name,
c.phone,
c.email,
c.address,

s.service_name,

CONCAT(u.first_name,' ',u.last_name) AS assigned_staff

FROM service_requests sr

LEFT JOIN customers c
ON sr.customer_id = c.id

LEFT JOIN services s
ON sr.service_id = s.id

LEFT JOIN users u
ON sr.assigned_to = u.id

WHERE sr.id = ?

LIMIT 1

";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0){

    $_SESSION['error']="Service Request Not Found.";

    header("Location: assigned.php");

    exit();

}

$request = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| COMPLETE REQUEST
|--------------------------------------------------------------------------
*/

if($_SERVER['REQUEST_METHOD']=="POST"){

    $notes = trim($_POST['completion_notes']);

    if(empty($notes)){

        $error = "Completion notes are required.";

    }else{

        $status = "Completed";

        $update = $conn->prepare("

        UPDATE service_requests

        SET

        status=?,

        completion_notes=?,

        completed_at=NOW()

        WHERE id=?

        ");

        $update->bind_param(

        "ssi",

        $status,

        $notes,

        $id

        );

        if($update->execute()){

            $_SESSION['success']="Service Request Completed Successfully.";

            header("Location: completed.php");

            exit();

        }else{

            $error="Failed to update request.";

        }

    }

}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1">

<title>Complete Service Request</title>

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

background:linear-gradient(135deg,#198754,#20c997);

color:white;

border-radius:18px 18px 0 0;

}

.info-box{

background:#f8f9fa;

border-left:5px solid #198754;

padding:15px;

border-radius:10px;

margin-bottom:15px;

}

.info-box h6{

margin-bottom:8px;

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

<?php include '../admin_sidebar.php'; ?>

<?php include '../topbar.php'; ?>

<div class="content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-check-circle text-success"></i>

Complete Service Request

</h2>

<a
href="assigned.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<?php if(isset($error)): ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php endif; ?>

<form method="POST">

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Service Request Details

</h4>

</div>

<div class="card-body">
    <!-- ===========================
     CUSTOMER INFORMATION
=========================== -->

<div class="row">

<div class="col-md-6">

<div class="info-box">

<h6>

<i class="fas fa-user text-primary"></i>

Customer Information

</h6>

<p><strong>Name:</strong> <?= htmlspecialchars($request['customer_name'] ?? '') ?></p>

<p><strong>Phone:</strong> <?= htmlspecialchars($request['customer_phone'] ?? '') ?></p>

<p><strong>Email:</strong>
<?= !empty($request['customer_email']) ? htmlspecialchars($request['customer_email']) : 'N/A'; ?>
</p>

<p><strong>Address:</strong><br>

<?= !empty($request['customer_address']) ? nl2br(htmlspecialchars($request['customer_address'])) : 'N/A'; ?>

</p>

</div>

</div>

<div class="col-md-6">

<div class="info-box">

<h6>

<i class="fas fa-tools text-success"></i>

Service Information

</h6>

<p>

<strong>Service:</strong>

<?= htmlspecialchars($request['service_name']) ?>

</p>

<p>

<strong>Title:</strong>

<?= htmlspecialchars($request['request_title']) ?>

</p>

<p>

<strong>Priority:</strong>

<span class="badge bg-warning text-dark">

<?= htmlspecialchars($request['priority']) ?>

</span>

</p>

<p>

<strong>Assigned To:</strong>

<?= !empty($request['assigned_staff']) ? htmlspecialchars($request['assigned_staff']) : 'Not Assigned'; ?>

</p>

<p>

<strong>Amount:</strong>

KES <?= number_format((float)$request['amount'],2) ?>

</p>

</div>

</div>

</div>

<!-- ===========================
     REQUEST DESCRIPTION
=========================== -->

<div class="mb-4">

<label class="form-label">

<strong>Request Description</strong>

</label>

<textarea
class="form-control"
rows="5"
readonly><?= htmlspecialchars($request['request_description']) ?></textarea>

</div>

<!-- ===========================
     COMPLETION NOTES
=========================== -->

<div class="mb-4">

<label class="form-label">

<strong>

Completion Notes

<span class="text-danger">*</span>

</strong>

</label>

<textarea

name="completion_notes"

class="form-control"

rows="6"

required

placeholder="Describe the work completed, recommendations, replaced parts, testing carried out, customer feedback, etc."></textarea>

</div>

<!-- ===========================
     ACTION BUTTONS
=========================== -->

<div class="text-end">

<a

href="assigned.php"

class="btn btn-secondary">

<i class="fas fa-times"></i>

Cancel

</a>

<button

type="submit"

class="btn btn-success">

<i class="fas fa-check-circle"></i>

Mark as Completed

</button>

</div>

</div>

</div>

</form>

</div>

<script>

document.addEventListener("DOMContentLoaded",function(){

const alert=document.querySelector(".alert");

if(alert){

setTimeout(function(){

alert.style.transition=".5s";

alert.style.opacity="0";

setTimeout(function(){

alert.remove();

},500);

},4000);

}

});

</script>

</body>

</html>