<?php

require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';
require_once '../../../includes/permissions.php';

if(!hasPermission('products.manage'))
{
    die("Access Denied");
}

$brands = $conn->query("
SELECT *
FROM brands
ORDER BY id DESC
");

?>

<!DOCTYPE html>
<html>
<head>

<title>Brands Management</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fc;
}

.main-content{
margin-left:260px;
padding:25px;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.brand-logo{
width:50px;
height:50px;
object-fit:cover;
border-radius:8px;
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
<button class="btn btn-primary d-lg-none sidebar-toggle"
onclick="toggleSidebar()">

<i class="fas fa-bars"></i>

</button>
<h2>

<i class="fas fa-copyright"></i>

Brands Management

</h2>

<a href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

Add Brand

</a>

</div>

<div class="card">

<div class="card-body">

<table class="table table-hover align-middle">

<thead>

<tr>

<th>ID</th>
<th>Logo</th>
<th>Brand Name</th>
<th>Description</th>
<th>Status</th>
<th>Actions</th>

</tr>

</thead>

<tbody>

<?php while($row=$brands->fetch_assoc()): ?>

<tr>

<td><?= $row['id']; ?></td>

<td>

<?php if(!empty($row['logo'])): ?>

<img
src="../../uploads/brands/<?= $row['logo']; ?>"
class="brand-logo">

<?php else: ?>

<span class="badge bg-secondary">
No Logo
</span>

<?php endif; ?>

</td>

<td>

<?= htmlspecialchars($row['brand_name']); ?>

</td>

<td>

<?= htmlspecialchars($row['description']); ?>

</td>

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

<a href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete Brand?')">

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