<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if (!hasPermission('manage_services')) {
    die("Access Denied");
}

if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
SELECT
    sr.*,
    s.service_name,
    u.full_name AS assigned_staff
FROM service_requests sr
LEFT JOIN services s ON sr.service_id = s.id
LEFT JOIN users u ON sr.assigned_to = u.id
WHERE sr.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$request = $stmt->get_result()->fetch_assoc();

if (!$request) {
    die("Service request not found.");
}

$message = "";

if (isset($_POST['complete_request'])) {

    $notes = trim($_POST['completion_notes']);

    $update = $conn->prepare("
    UPDATE service_requests
    SET
        status='Completed',
        completion_notes=?,
        completed_at=NOW()
    WHERE id=?
    ");

    $update->bind_param("si", $notes, $id);

    if ($update->execute()) {

        $_SESSION['success'] = "Service request completed successfully.";

        header("Location:view.php?id=".$id);
        exit;

    } else {

        $message = '<div class="alert alert-danger">
        Failed to complete request.
        </div>';

    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Complete Service Request</title>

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
    background:linear-gradient(135deg,#198754,#38c172);
    color:white;
}

textarea{
    resize:none;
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

 <?php include '../../../admin/admin_sidebar.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-check-circle text-success"></i>

Complete Service Request

</h2>

<a href="view.php?id=<?= $id; ?>" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<?= $message ?>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Complete Request

</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label class="form-label">Request Title</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($request['request_title']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">Customer</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($request['customer_name']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">Service</label>

<input
type="text"
class="form-control"
value="<?= htmlspecialchars($request['service_name']); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">Assigned Staff</label>

<input
type="text"
class="form-control"
value="<?= !empty($request['assigned_staff']) ? htmlspecialchars($request['assigned_staff']) : 'Not Assigned'; ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">Completion Notes</label>

<textarea
name="completion_notes"
rows="6"
class="form-control"
placeholder="Describe the work completed..."
required></textarea>

</div>

<button
type="submit"
name="complete_request"
class="btn btn-success">

<i class="fas fa-check-circle"></i>

Mark as Completed

</button>

</form>

</div>

</div>

</div>

</body>

</html>