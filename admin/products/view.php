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

if(!isset($_GET['id']))
{
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("

SELECT

p.*,
c.category_name,
b.brand_name

FROM products p

LEFT JOIN product_categories c
ON p.category_id = c.id

LEFT JOIN brands b
ON p.brand_id = b.id

WHERE p.id = ?

");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0)
{
    die("Product not found");
}

$product = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>
<?= htmlspecialchars($product['product_name']); ?>
</title>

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
background:white;
padding:20px;
border-radius:15px;
margin-bottom:20px;
box-shadow:0 2px 10px rgba(0,0,0,.08);
}

.product-card{
background:white;
border-radius:15px;
overflow:hidden;
box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.product-image{
width:100%;
height:350px;
object-fit:cover;
background:#f8f9fa;
}

.info-box{
padding:25px;
}

.info-row{
padding:12px 0;
border-bottom:1px solid #eee;
}

.label{
font-weight:600;
color:#555;
}

.price{
font-size:22px;
font-weight:700;
color:#198754;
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

<i class="fas fa-box-open"></i>

Product Details

</h2>

<div>

<a
href="edit.php?id=<?= $product['id']; ?>"
class="btn btn-warning">

<i class="fas fa-edit"></i>

Edit

</a>

<a
href="index.php"
class="btn btn-secondary">

Back

</a>

</div>

</div>

<div class="product-card">

<div class="row g-0">

<div class="col-lg-4">

<?php if(!empty($product['image'])): ?>

<img
src="../../uploads/products/<?= $product['image']; ?>"
class="product-image">

<?php else: ?>

<img
src="../../assets/images/no-image.png"
class="product-image">

<?php endif; ?>

</div>

<div class="col-lg-8">

<div class="info-box">

<h2>

<?= htmlspecialchars($product['product_name']); ?>

</h2>

<p class="text-muted">

<?= htmlspecialchars($product['short_description']); ?>

</p>

<div class="info-row row">

<div class="col-md-4 label">
Product Code
</div>

<div class="col-md-8">
<?= $product['product_code']; ?>
</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Category
</div>

<div class="col-md-8">
<?= htmlspecialchars($product['category_name']); ?>
</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Brand
</div>

<div class="col-md-8">
<?= htmlspecialchars($product['brand_name']); ?>
</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Buying Price
</div>

<div class="col-md-8">
KES <?= number_format($product['purchase_price'],2); ?>
</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Selling Price
</div>

<div class="col-md-8 price">
KES <?= number_format($product['selling_price'],2); ?>
</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Stock Quantity
</div>

<div class="col-md-8">

<?php if($product['quantity'] <= $product['minimum_stock']): ?>

<span class="badge bg-danger">

<?= $product['quantity']; ?>

Low Stock

</span>

<?php else: ?>

<span class="badge bg-success">

<?= $product['quantity']; ?>

Available

</span>

<?php endif; ?>

</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Minimum Stock
</div>

<div class="col-md-8">
<?= $product['minimum_stock']; ?>
</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Featured
</div>

<div class="col-md-8">

<?php if($product['featured']=='Yes'): ?>

<span class="badge bg-primary">

Featured

</span>

<?php else: ?>

<span class="badge bg-secondary">

No

</span>

<?php endif; ?>

</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Status
</div>

<div class="col-md-8">

<?php if($product['status']=='Active'): ?>

<span class="badge bg-success">

Active

</span>

<?php else: ?>

<span class="badge bg-danger">

Inactive

</span>

<?php endif; ?>

</div>

</div>

<div class="info-row row">

<div class="col-md-4 label">
Created On
</div>

<div class="col-md-8">
<?= date('d M Y h:i A',strtotime($product['created_at'])); ?>
</div>

</div>

</div>

</div>

</div>

</div>

<div class="card mt-4 border-0 shadow-sm">

<div class="card-header bg-primary text-white">

Description

</div>

<div class="card-body">

<?= nl2br(htmlspecialchars($product['description'])); ?>

</div>

</div>

</div>

</body>

</html>