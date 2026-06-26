<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if (
    !hasPermission('products.edit') &&
    !hasPermission('products.manage')
) {
    die("Access Denied");
}

if (!isset($_GET['id'])) {
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| GET PRODUCT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT *
FROM products
WHERE id=?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Product not found");
}

$product = $result->fetch_assoc();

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

$message = '';

/*
|--------------------------------------------------------------------------
| UPDATE PRODUCT
|--------------------------------------------------------------------------
*/

if (isset($_POST['update_product'])) {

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

    $image = $product['image'];

    /*
    |--------------------------------------------------------------------------
    | IMAGE UPLOAD
    |--------------------------------------------------------------------------
    */

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ) {

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        if (in_array($ext, $allowed)) {

            $new_image =
                time() .
                rand(1000, 9999) .
                '.' . $ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                '../../uploads/products/' . $new_image
            );

            if (
                !empty($product['image']) &&
                file_exists('../../uploads/products/' . $product['image'])
            ) {
                unlink('../../uploads/products/' . $product['image']);
            }

            $image = $new_image;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE QUERY
    |--------------------------------------------------------------------------
    */

    $update = $conn->prepare("
    UPDATE products SET

        category_id=?,
        brand_id=?,

        product_name=?,

        short_description=?,
        description=?,

        purchase_price=?,
        selling_price=?,

        quantity=?,
        minimum_stock=?,

        image=?,

        featured=?,
        status=?

    WHERE id=?

    ");

    $update->bind_param(

        "iisssddiisssi",

        $category_id,
        $brand_id,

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

        $id

    );

    if ($update->execute()) {

        $_SESSION['success'] =
            "Product updated successfully.";

        header("Location:index.php");
        exit;
    } else {

        $message =
            '<div class="alert alert-danger">
            Failed to update product.
            </div>';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Product</title>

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

.card-header{
background:#0d6efd;
color:white;
}

.product-preview{
width:150px;
height:150px;
object-fit:cover;
border-radius:10px;
border:1px solid #ddd;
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

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>
<i class="fas fa-edit"></i>
Edit Product
</h2>

<a href="index.php" class="btn btn-secondary">
Back
</a>

</div>

<?= $message; ?>

<div class="card">

<div class="card-header">
<h4 class="mb-0">Update Product</h4>
</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>Category</label>

<select name="category_id"
class="form-select"
required>

<?php while($cat = $categories->fetch_assoc()): ?>

<option
value="<?= $cat['id']; ?>"
<?= ($cat['id']==$product['category_id']) ? 'selected' : ''; ?>>

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Brand</label>

<select name="brand_id"
class="form-select"
required>

<?php while($brand = $brands->fetch_assoc()): ?>

<option
value="<?= $brand['id']; ?>"
<?= ($brand['id']==$product['brand_id']) ? 'selected' : ''; ?>>

<?= htmlspecialchars($brand['brand_name']); ?>

</option>

<?php endwhile; ?>

</select>

</div>

</div>

<div class="mb-3">

<label>Product Name</label>

<input
type="text"
name="product_name"
class="form-control"
value="<?= htmlspecialchars($product['product_name']); ?>"
required>

</div>

<div class="mb-3">

<label>Short Description</label>

<textarea
name="short_description"
class="form-control"><?= htmlspecialchars($product['short_description']); ?></textarea>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
rows="5"
class="form-control"><?= htmlspecialchars($product['description']); ?></textarea>

</div>

<div class="row">

<div class="col-md-3 mb-3">

<label>Purchase Price</label>

<input
type="number"
step="0.01"
name="purchase_price"
class="form-control"
value="<?= $product['purchase_price']; ?>">

</div>

<div class="col-md-3 mb-3">

<label>Selling Price</label>

<input
type="number"
step="0.01"
name="selling_price"
class="form-control"
value="<?= $product['selling_price']; ?>">

</div>

<div class="col-md-3 mb-3">

<label>Quantity</label>

<input
type="number"
name="quantity"
class="form-control"
value="<?= $product['quantity']; ?>">

</div>

<div class="col-md-3 mb-3">

<label>Minimum Stock</label>

<input
type="number"
name="minimum_stock"
class="form-control"
value="<?= $product['minimum_stock']; ?>">

</div>

</div>

<div class="mb-3">

<label>Current Image</label><br>

<?php if(!empty($product['image'])): ?>

<img
src="../../uploads/products/<?= $product['image']; ?>"
class="product-preview">

<?php else: ?>

<img
src="../../assets/images/no-image.png"
class="product-preview">

<?php endif; ?>

</div>

<div class="mb-3">

<label>Replace Image</label>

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

<option value="Yes"
<?= ($product['featured']=='Yes') ? 'selected' : ''; ?>>
Yes
</option>

<option value="No"
<?= ($product['featured']=='No') ? 'selected' : ''; ?>>
No
</option>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="Active"
<?= ($product['status']=='Active') ? 'selected' : ''; ?>>
Active
</option>

<option value="Inactive"
<?= ($product['status']=='Inactive') ? 'selected' : ''; ?>>
Inactive
</option>

</select>

</div>

</div>

<button
type="submit"
name="update_product"
class="btn btn-primary">

<i class="fas fa-save"></i>

Update Product

</button>

</form>

</div>

</div>

</div>

</body>
</html>