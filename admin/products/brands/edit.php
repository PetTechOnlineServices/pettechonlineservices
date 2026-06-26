<?php

require_once '../../../includes/config.php';

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
SELECT *
FROM brands
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$brand =
$stmt->get_result()->fetch_assoc();

if(!$brand)
{
die("Brand not found");
}

if(isset($_POST['update']))
{

$logo = $brand['logo'];

if(isset($_FILES['logo']) &&
$_FILES['logo']['error']==0)
{

$ext = strtolower(
pathinfo(
$_FILES['logo']['name'],
PATHINFO_EXTENSION
));

$logo =
time().rand(1000,9999).'.'.$ext;

move_uploaded_file(
$_FILES['logo']['tmp_name'],
'../../uploads/brands/'.$logo
);

}

$stmt = $conn->prepare("
UPDATE brands
SET

brand_name=?,
description=?,
logo=?,
status=?

WHERE id=?
");

$stmt->bind_param(
"ssssi",
$_POST['brand_name'],
$_POST['description'],
$logo,
$_POST['status'],
$id
);

$stmt->execute();

$_SESSION['success'] =
"Brand updated.";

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

edit Brand

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">

<label>Brand Name</label>
<input
type="text"
name="brand_name"
class="form-control"
required
value="<?= htmlspecialchars($brand['brand_name']); ?>">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"><?= htmlspecialchars($brand['description']); ?></textarea>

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