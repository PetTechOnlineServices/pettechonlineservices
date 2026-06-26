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

$request_id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| GET REQUEST
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT *
FROM service_requests
WHERE id=?
");

$stmt->bind_param("i",$request_id);
$stmt->execute();

$request = $stmt->get_result()->fetch_assoc();

if(!$request)
{
    die("Request not found");
}

/*
|--------------------------------------------------------------------------
| GET STAFF USERS
|--------------------------------------------------------------------------
*/

$staff = $conn->query("
SELECT
id,
full_name
FROM users
WHERE status='Active'
ORDER BY full_name ASC
");

$message = '';

/*
|--------------------------------------------------------------------------
| ASSIGN REQUEST
|--------------------------------------------------------------------------
*/

if(isset($_POST['assign']))
{

    $assigned_to = (int)$_POST['assigned_to'];

    $update = $conn->prepare("
    UPDATE service_requests
    SET

    assigned_to=?,
    status='Assigned'

    WHERE id=?
    ");

    $update->bind_param(
        "ii",
        $assigned_to,
        $request_id
    );

    if($update->execute())
    {

        $_SESSION['success'] =
        "Request assigned successfully.";

        header("Location:view.php?id=".$request_id);
        exit;

    }
    else
    {

        $message =
        '<div class="alert alert-danger">
        Failed to assign request.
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

<title>Assign Request</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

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
background:linear-gradient(
135deg,
#ffc107,
#ffda6a
);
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

<?php include '../side_dashboard.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between mb-4">

<h2>

<i class="fas fa-user-plus text-warning"></i>

Assign Request

</h2>

<a
href="view.php?id=<?= $request_id ?>"
class="btn btn-secondary">

Back

</a>

</div>

<?= $message ?>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Assign Service Request

</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">

Request Title

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($request['request_title']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Customer

</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($request['customer_name']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">

Assign To Staff

</label>

<select
name="assigned_to"
class="form-select"
required>

<option value="">
Select Staff Member
</option>

<?php while($user = $staff->fetch_assoc()): ?>

<option value="<?= $user['id']; ?>">

<?= htmlspecialchars($user['full_name']); ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Priority

</label>

<input
type="text"
class="form-control"
value="<?= $request['priority']; ?>"
readonly>

</div>

<button
type="submit"
name="assign"
class="btn btn-warning">

<i class="fas fa-user-check"></i>

Assign Request

</button>

</form>

</div>

</div>

</div>

</body>

</html>