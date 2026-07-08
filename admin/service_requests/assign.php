<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if (!hasPermission('manage_services')) {
    die("Access Denied");
}

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$request_id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| Get Request
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT sr.*, s.service_name
FROM service_requests sr
LEFT JOIN services s
ON sr.service_id=s.id
WHERE sr.id=?
");

$stmt->bind_param("i", $request_id);
$stmt->execute();

$request = $stmt->get_result()->fetch_assoc();

if (!$request) {
    die("Service request not found.");
}

/*
|--------------------------------------------------------------------------
| Get Staff
|--------------------------------------------------------------------------
*/

$staff = $conn->query("
SELECT id, first_name, last_name
FROM users
WHERE status='Active'
ORDER BY first_name ASC
");

/*
|--------------------------------------------------------------------------
| Assign Request
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $assigned_to = (int)$_POST['assigned_to'];

    $stmt = $conn->prepare("
    UPDATE service_requests
    SET
        assigned_to=?,
        status='Assigned',
        assigned_at=NOW()
    WHERE id=?
    ");

    $stmt->bind_param("ii", $assigned_to, $request_id);

    if ($stmt->execute()) {

        header("Location:index.php?assigned=1");
        exit();

    } else {

        $error = "Failed to assign request.";

    }

}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Assign Service Request</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f5f7fb;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

</style>

</head>

<body>

<?php include '../admin_sidebar.php'; ?>

<div class="container mt-4">

<div class="row justify-content-center">

<div class="col-lg-7">

<div class="card">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="fas fa-user-plus"></i>

Assign Service Request

</h4>

</div>

<div class="card-body">

<?php if(isset($error)): ?>

<div class="alert alert-danger">

<?= $error; ?>

</div>

<?php endif; ?>

<table class="table table-bordered">

<tr>
<th width="35%">Customer</th>
<td><?= htmlspecialchars($request['customer_name']); ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?= htmlspecialchars($request['customer_phone']); ?></td>
</tr>

<tr>
<th>Service</th>
<td><?= htmlspecialchars($request['service_name']); ?></td>
</tr>

<tr>
<th>Title</th>
<td><?= htmlspecialchars($request['request_title']); ?></td>
</tr>

<tr>
<th>Priority</th>
<td><?= htmlspecialchars($request['priority']); ?></td>
</tr>

<tr>
<th>Amount</th>
<td>KES <?= number_format($request['amount'],2); ?></td>
</tr>

</table>

<form method="POST">

<div class="mb-3">

<label class="form-label">

Assign To

</label>

<select name="assigned_to" class="form-select" required>

<option value="">Select Staff</option>
<?php
$staff = $conn->query("
    SELECT id, first_name, last_name
    FROM users
    WHERE role_id = 2
    ORDER BY first_name ASC
");
?>

<?php while($user = $staff->fetch_assoc()): ?>
    <option value="<?= $user['id']; ?>">
        <?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
    </option>
<?php endwhile; ?>

</select>

</div>

<div class="d-flex justify-content-between">

<a href="index.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

<button class="btn btn-success">

<i class="fas fa-check"></i>

Assign Request

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>