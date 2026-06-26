<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
    !hasPermission('products.create') &&
    !hasPermission('products.manage')
)
{
    die("Access Denied");
}

$message = '';

/*
|--------------------------------------------------------------------------
| GET CATEGORIES
|--------------------------------------------------------------------------
*/

$categories = $conn->query("
SELECT *
FROM product_categories
WHERE status='Active'
ORDER BY category_name ASC
");

/*
|--------------------------------------------------------------------------
| GET BRANDS
|--------------------------------------------------------------------------
*/

$brands = $conn->query("
SELECT *
FROM brands
WHERE status='Active'
ORDER BY brand_name ASC
");

/*
|--------------------------------------------------------------------------
| SAVE PRODUCT
|--------------------------------------------------------------------------
*/

if(isset($_POST['save_product']))
{

    $category_id       = (int)$_POST['category_id'];
    $brand_id          = (int)$_POST['brand_id'];

    $product_name      = trim($_POST['product_name']);
    $short_description = trim($_POST['short_description']);
    $description       = trim($_POST['description']);

    $purchase_price    = $_POST['purchase_price'];
    $selling_price     = $_POST['selling_price'];

    $quantity          = $_POST['quantity'];
    $minimum_stock     = $_POST['minimum_stock'];

    $featured          = $_POST['featured'];
    $status            = $_POST['status'];

    $product_code =
    'PT-' .
    strtoupper(
        substr(md5(time()),0,8)
    );

    $image = '';

    /*
    |--------------------------------------------------------------------------
    | IMAGE UPLOAD
    |--------------------------------------------------------------------------
    */

    if(
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    )
    {

        $allowed =
        ['jpg','jpeg','png','webp'];

        $ext =
        strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        if(in_array($ext,$allowed))
        {

            $image =
            time().
            rand(1000,9999).
            '.'.$ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                '../../uploads/products/'.$image
            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | INSERT PRODUCT
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
    INSERT INTO products
    (

        category_id,
        brand_id,

        product_code,

        product_name,

        short_description,
        description,

        purchase_price,
        selling_price,

        quantity,
        minimum_stock,

        image,

        featured,
        status,

        created_by

    )

    VALUES

    (

        ?,?,

        ?,

        ?,

        ?,?,

        ?,?,

        ?,?,

        ?,

        ?,?,

        ?

    )

    ");

    $stmt->bind_param(

        "iissssddiisssi",

        $category_id,
        $brand_id,

        $product_code,

        $product_name,

        $short_description,
        $description,

        $purchase_price,
        $selling_price,

        $quantity,
        $minimum_stock,

        $image,

        $featured,
        $status,

        $_SESSION['user_id']

    );

    if($stmt->execute())
    {

        $_SESSION['success'] =
        "Product created successfully.";

        header("Location:index.php");
        exit;

    }
    else
    {

        $message =
        '<div class="alert alert-danger">
        Failed to save product.
        </div>';

    }

}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>Add Product</title>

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

.card{
border:none;
border-radius:15px;
box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.card-header{
background:#0d6efd;
color:white;
padding:18px;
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

<i class="fas fa-plus-circle"></i>

Add Product

</h2>

<a
href="index.php"
class="btn btn-secondary">

Back

</a>

</div>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Product Information

</h4>

</div>

<div class="card-body">

<?= $message ?>

<form
method="POST"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>

Category

</label>

<select
name="category_id"
class="form-select"
required>

<option value="">

Select Category

</option>

<?php while($cat = $categories->fetch_assoc()): ?>

<option value="<?= $cat['id']; ?>">

<?= $cat['category_name']; ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label>

Brand

</label>

<select
name="brand_id"
class="form-select"
required>

<option value="">

Select Brand

</option>

<?php while($brand = $brands->fetch_assoc()): ?>

<option value="<?= $brand['id']; ?>">

<?= $brand['brand_name']; ?>

</option>

<?php endwhile; ?>

</select>

</div>

</div>

<div class="mb-3">

<label>

Product Name

</label>

<input
type="text"
name="product_name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Short Description

</label>

<textarea
name="short_description"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>

Description

</label>

<textarea
name="description"
class="form-control"
rows="5"></textarea>

</div>

<div class="row">

<div class="col-md-3 mb-3">

<label>Buying Price</label>

<input
type="number"
step="0.01"
name="purchase_price"
class="form-control">

</div>

<div class="col-md-3 mb-3">

<label>Selling Price</label>

<input
type="number"
step="0.01"
name="selling_price"
class="form-control">

</div>

<div class="col-md-3 mb-3">

<label>Quantity</label>

<input
type="number"
name="quantity"
class="form-control"
value="0">

</div>

<div class="col-md-3 mb-3">

<label>Minimum Stock</label>

<input
type="number"
name="minimum_stock"
class="form-control"
value="5">

</div>

</div>

<div class="mb-3">

<label>

Product Image

</label>

<input
type="file"
name="image"
class="form-control">

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Featured</label>

<select
name="featured"
class="form-select">

<option value="No">

No

</option>

<option value="Yes">

Yes

</option>

</select>

</div>

<div class="col-md-6 mb-3">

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

</div>

<button
type="submit"
name="save_product"
class="btn btn-primary">

<i class="fas fa-save"></i>

Save Product

</button>

</form>

</div>

</div>

</div>

</body>

</html>