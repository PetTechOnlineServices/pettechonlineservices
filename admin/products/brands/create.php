<?php

require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(isset($_POST['save']))
{

$brand_name = trim($_POST['brand_name']);
$description = trim($_POST['description']);
$status = $_POST['status'];

$logo = '';

if(isset($_FILES['logo']) &&
$_FILES['logo']['error']==0)
{

$ext = strtolower(
pathinfo(
$_FILES['logo']['name'],
PATHINFO_EXTENSION
));

$allowed = ['jpg','jpeg','png','webp'];

if(in_array($ext,$allowed))
{

$logo =
time().rand(1000,9999).'.'.$ext;

move_uploaded_file(
$_FILES['logo']['tmp_name'],
'../../uploads/brands/'.$logo
);

}

}

$stmt = $conn->prepare("
INSERT INTO brands
(
brand_name,
description,
logo,
status
)
VALUES
(
?,?,?,?
)
");

$stmt->bind_param(
"ssss",
$brand_name,
$description,
$logo,
$status
);

$stmt->execute();

$_SESSION['success'] =
"Brand created successfully.";

header("Location:index.php");
exit;

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Brand</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body

<?php include '../../admin_sidebar.php'; ?>

<div style="margin-left:260px;padding:25px;">

<div class="card">

<div class="card-header bg-primary text-white">

Add Brand

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Brand Name</label>

<input
type="text"
name="brand_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Logo</label>

<input
type="file"
name="logo"
class="form-control">

</div>

<div class="mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="Active">
Active
</option>

<option value="Inactive">
Inactive
</option>

</select>

</div>

<button
type="submit"
name="save"
class="btn btn-success">

Save Brand

</button>

</form>

</div>

</div>

</div>

</body>
</html>