<?php
require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';
if(
!hasPermission('services.view') &&
!hasPermission('services.manage')
){
    die("Access Denied");
}

$categories = $conn->query("
SELECT *
FROM service_categories
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Service Categories</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

.content-area{
    margin-left:260px;
    padding:20px;
}

.page-card{
    background:#fff;
    border:none;
    border-radius:18px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.table thead{
    background:#0d6efd;
    color:#fff;
}

.badge-active{
    background:#198754;
}

.badge-inactive{
    background:#dc3545;
}

@media(max-width:991px){

.content-area{
    margin-left:0;
}

}

</style>

</head>

<body>

<?php include '../admin_sidebar.php'; ?>
<?php include '../topbar.php'; ?>

<div class="content-area">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-layer-group text-primary"></i>

Service Categories

</h2>

<a
href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

Add Category

</a>

</div>

<?php if(isset($_SESSION['success'])): ?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>

<div class="card page-card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>#</th>
<th>Category Name</th>
<th>Description</th>
<th>Status</th>
<th>Created</th>
<th width="220">Actions</th>

</tr>

</thead>

<tbody>

<?php if($categories->num_rows > 0): ?>

<?php while($row = $categories->fetch_assoc()): ?>

<tr>

<td><?= $row['id']; ?></td>

<td>

<strong>

<?= htmlspecialchars($row['category_name']); ?>

</strong>

</td>

<td>

<?= htmlspecialchars($row['description']); ?>

</td>

<td>

<?php if($row['status'] == 'Active'): ?>

<span class="badge badge-active">

Active

</span>

<?php else: ?>

<span class="badge badge-inactive">

Inactive

</span>

<?php endif; ?>

</td>

<td>

<?= date(
'd M Y',
strtotime($row['created_at'])
); ?>

</td>

<td>

<a
href="view.php?id=<?= $row['id']; ?>"
class="btn btn-sm btn-info">

<i class="fas fa-eye"></i>

</a>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-sm btn-warning">

<i class="fas fa-edit"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-sm btn-danger"
onclick="return confirm('Delete this category?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>

<td colspan="6" class="text-center">

No Categories Found

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>

</html>