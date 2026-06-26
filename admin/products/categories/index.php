<?php

require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/permissions.php';

if(
    !hasPermission('categories.manage')
)
{
    die("Access Denied");
}

$categories = $conn->query("
SELECT *
FROM product_categories
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Categories</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

.main-content{
margin-left:260px;
padding:25px;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 2px 15px rgba(0,0,0,.08);
}

@media(max-width:991px){
.main-content{
margin-left:0;
}
}

</style>

</head>

<body>

<?php include '../../admin_sidebar.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between mb-4">

<h2>
<i class="fas fa-tags"></i>
Product Categories
</h2>

<a href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

Add Category

</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead>

<tr>

<th>ID</th>
<th>Category</th>
<th>Description</th>
<th>Status</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row=$categories->fetch_assoc()): ?>

<tr>

<td><?= $row['id']; ?></td>

<td><?= htmlspecialchars($row['category_name']); ?></td>

<td><?= htmlspecialchars($row['description']); ?></td>

<td>

<?php if($row['status']=='Active'): ?>

<span class="badge bg-success">

Active

</span>

<?php else: ?>

<span class="badge bg-danger">

Inactive

</span>

<?php endif; ?>

</td>

<td>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete category?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

</body>
</html>