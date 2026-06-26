<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
    !hasPermission('products.view') &&
    !hasPermission('products.manage')
)
{
    die("Access Denied");
}

$query = "

SELECT

p.*,
c.category_name,
b.brand_name

FROM products p

LEFT JOIN product_categories c
ON p.category_id = c.id

LEFT JOIN brands b
ON p.brand_id = b.id

ORDER BY p.id DESC

";

$products = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Products Management</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

<style>

body{
background:#f4f7fc;
}

.main-content{
margin-left:260px;
padding:25px;
}

.page-header{
background:#fff;
padding:20px;
border-radius:15px;
margin-bottom:20px;
box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.custom-card{
background:#fff;
border:none;
border-radius:15px;
box-shadow:0 2px 15px rgba(0,0,0,.08);
overflow:hidden;
}

.card-header{
background:#0d6efd;
color:white;
padding:18px;
}

.table img{
width:60px;
height:60px;
object-fit:cover;
border-radius:10px;
}

.low-stock{
color:#dc3545;
font-weight:bold;
}

.in-stock{
color:#198754;
font-weight:bold;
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

<?php include '../admin_sidebar.php'; ?>

<div class="main-content">

<div class="page-header d-flex justify-content-between align-items-center">

<h2>

<i class="fas fa-box"></i>

Products Management

</h2>

<a
href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>

Add Product

</a>

</div>

<?php if(isset($_SESSION['success'])): ?>

<div class="alert alert-success">

<?= $_SESSION['success']; ?>

</div>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<div class="alert alert-danger">

<?= $_SESSION['error']; ?>

</div>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>

<div class="custom-card">

<div class="card-header d-flex justify-content-between">

<h4 class="mb-0">

Products List

</h4>

<input
type="text"
id="searchInput"
class="form-control"
style="width:300px;"
placeholder="Search products...">

</div>

<div class="table-responsive">

<table
class="table table-hover align-middle"
id="productsTable">

<thead class="table-primary">

<tr>

<th>ID</th>

<th>Image</th>

<th>Product</th>

<th>Category</th>

<th>Brand</th>

<th>Buying</th>

<th>Selling</th>

<th>Stock</th>

<th>Status</th>

<th width="120">
Actions
</th>
<th width="220">
stock Movements
</th>

</tr>

</thead>

<tbody>

<?php while($row = $products->fetch_assoc()): ?>

<tr>

<td>

#<?= $row['id']; ?>

</td>

<td>

<?php if(!empty($row['image'])): ?>

<img
src="../../uploads/products/<?= $row['image']; ?>">

<?php else: ?>

<img
src="../../assets/images/no-image.png">

<?php endif; ?>

</td>

<td>

<strong>

<?= htmlspecialchars($row['product_name']); ?>

</strong>

<br>

<small>

<?= $row['product_code']; ?>

</small>

</td>

<td>

<?= htmlspecialchars($row['category_name']); ?>

</td>

<td>

<?= htmlspecialchars($row['brand_name']); ?>

</td>

<td>

KES <?= number_format($row['purchase_price'],2); ?>

</td>

<td>

KES <?= number_format($row['selling_price'],2); ?>

</td>

<td>

<?php if($row['quantity'] <= $row['minimum_stock']): ?>

<span class="low-stock">

<?= $row['quantity']; ?>

(Low)

</span>

<?php else: ?>

<span class="in-stock">

<?= $row['quantity']; ?>

</span>

<?php endif; ?>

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

<a
href="view.php?id=<?= $row['id']; ?>"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

</a>

<a
href="edit.php?id=<?= $row['id']; ?>"
class="btn btn-warning btn-sm">

<i class="fas fa-edit"></i>

</a>

<a
href="delete.php?id=<?= $row['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm(
'Are you sure you want to permanently delete this product?'
);">

<i class="fas fa-trash"></i>

</a>


</td>
<td>
    <a href="stock_in.php" class="btn btn-success">
    <i class="fas fa-plus"></i> In
</a>

<a href="stock_out.php" class="btn btn-danger">
    <i class="fas fa-minus"></i> Out
</a>

<a href="stock_movements.php" class="btn btn-primary">
    <i class="fas fa-history"></i> Movements
</a>
</td>
</tr>


<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

document
.getElementById('searchInput')
.addEventListener('keyup', function(){

let value =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
'#productsTable tbody tr'
);

rows.forEach(row=>{

row.style.display =
row.innerText
.toLowerCase()
.includes(value)

? ''

: 'none';

});

});

</script>

</body>

</html>