<?php

require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(isset($_POST['save']))
{

$name = trim($_POST['category_name']);

$description = trim($_POST['description']);

$status = $_POST['status'];

$stmt = $conn->prepare("
INSERT INTO product_categories
(
category_name,
description,
status
)
VALUES
(
?,?,?
)
");

$stmt->bind_param(
"sss",
$name,
$description,
$status
);

if($stmt->execute())
{

$_SESSION['success'] =
"Category created successfully.";

header("Location:index.php");
exit;

}

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Add Category</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

</head>

<body>

<?php include '../../admin_sidebar.php'; ?>

<div style="margin-left:260px;padding:25px;">

<div class="card">

<div class="card-header bg-primary text-white">

Add Category

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>Category Name</label>

<input
type="text"
name="category_name"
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

Save Category

</button>

</form>

</div>

</div>

</div>

</body>
</html>