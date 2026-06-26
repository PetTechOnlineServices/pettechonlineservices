<?php

require_once '../../../includes/config.php';

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
SELECT *
FROM product_categories
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$category =
$stmt->get_result()->fetch_assoc();

if(isset($_POST['update']))
{

$stmt = $conn->prepare("
UPDATE product_categories
SET

category_name=?,
description=?,
status=?

WHERE id=?
");

$stmt->bind_param(
"sssi",
$_POST['category_name'],
$_POST['description'],
$_POST['status'],
$id
);

$stmt->execute();

$_SESSION['success'] =
"Category updated.";

header("Location:index.php");
exit;

}

?>

<?php include '../../admin_sidebar.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">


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
required
value="<?= htmlspecialchars($category['category_name']); ?>">
</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control"><?= htmlspecialchars($category['description']); ?></textarea>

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

<!-- Use same form as create.php and prefill values -->