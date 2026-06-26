<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(!hasPermission('manage_services'))
{
    die("Access Denied");
}

if(!isset($_GET['id']))
{
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| GET SERVICE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT *
FROM services
WHERE id = ?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$service = $stmt->get_result()->fetch_assoc();

if(!$service)
{
    die("Service not found");
}

$message = '';

/*
|--------------------------------------------------------------------------
| GET CATEGORIES
|--------------------------------------------------------------------------
*/

$categories = $conn->query("
SELECT *
FROM service_categories
WHERE status='Active'
ORDER BY category_name ASC
");

/*
|--------------------------------------------------------------------------
| UPDATE SERVICE
|--------------------------------------------------------------------------
*/

if(isset($_POST['update_service']))
{

    $category_id = (int)$_POST['category_id'];
    $service_name = trim($_POST['service_name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $status = $_POST['status'];

    $image = $service['image'];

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

        $allowed = ['jpg','jpeg','png','webp'];

        $ext = strtolower(
            pathinfo(
                $_FILES['image']['name'],
                PATHINFO_EXTENSION
            )
        );

        if(in_array($ext,$allowed))
        {

            if(
                !empty($service['image']) &&
                file_exists(
                    '../../uploads/services/' .
                    $service['image']
                )
            )
            {
                unlink(
                    '../../uploads/services/' .
                    $service['image']
                );
            }

            $image =
            time().
            rand(1000,9999).
            '.'.$ext;

            move_uploaded_file(
                $_FILES['image']['tmp_name'],
                '../../uploads/services/' .
                $image
            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    $update = $conn->prepare("
    UPDATE services
    SET

    service_name=?,
    description=?,
    price=?,
    image=?,
    status=?

    WHERE id=?

    ");

    $update->bind_param(
        "ssdssi",
        $service_name,
        $description,
        $price,
        $image,
        $status,
        $id
    );

    if($update->execute())
    {

        $_SESSION['success'] =
        "Service updated successfully.";

        header("Location:index.php");
        exit;

    }
    else
    {

        $message =
        '<div class="alert alert-danger">
        Failed to update service.
        </div>';

    }

}

?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Edit Service</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
background:#f4f7fc;
font-family:'Segoe UI',sans-serif;
}

.main-content{
margin-left:260px;
padding:25px;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 3px 15px rgba(0,0,0,.08);
}

.card-header{
background:#ffc107;
color:#000;
}

.preview{
width:150px;
height:150px;
border-radius:10px;
object-fit:cover;
border:1px solid #ddd;
margin-top:10px;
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

<div class="d-flex justify-content-between mb-4">

<h2>

<i class="fas fa-edit"></i>

Edit Service

</h2>

<a href="index.php"
class="btn btn-secondary">

Back

</a>

</div>

<?= $message ?>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Update Service

</h4>

</div>

<div class="card-body">

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label>Service Category</label>

<select
name="category_id"
class="form-select"
required>

<option value="">
Select Category
</option>

<?php while($cat = $categories->fetch_assoc()): ?>

<option
value="<?= $cat['id']; ?>"
<?= ($cat['id']==$service['id']) ? 'selected' : ''; ?>>

<?= htmlspecialchars($cat['category_name']); ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="col-md-6 mb-3">

<label>Service Name</label>

<input
type="text"
name="service_name"
class="form-control"
value="<?= htmlspecialchars($service['service_name']); ?>"
required>

</div>

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
rows="5"
class="form-control"><?= htmlspecialchars($service['description']); ?></textarea>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label>Price (KES)</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
value="<?= $service['price']; ?>"
required>

</div>

<div class="col-md-6 mb-3">

<label>Status</label>

<select
name="status"
class="form-select">

<option value="Active"
<?= ($service['status']=='Active') ? 'selected' : ''; ?>>
Active
</option>

<option value="Inactive"
<?= ($service['status']=='Inactive') ? 'selected' : ''; ?>>
Inactive
</option>

</select>

</div>

</div>

<div class="mb-3">

<label>Current Image</label>

<br>

<?php if(!empty($service['image'])): ?>

<img
src="../../uploads/services/<?= $service['image']; ?>"
id="preview"
class="preview">

<?php else: ?>

<img
src="../../assets/images/no-image.png"
id="preview"
class="preview">

<?php endif; ?>

</div>

<div class="mb-3">

<label>Change Image</label>

<input
type="file"
name="image"
id="imageInput"
class="form-control">

</div>

<button
type="submit"
name="update_service"
class="btn btn-warning">

<i class="fas fa-save"></i>

Update Service

</button>

</form>

</div>

</div>

</div>

<script>

document
.getElementById('imageInput')
.addEventListener('change',function(){

const file = this.files[0];

if(file)
{
document.getElementById('preview').src =
URL.createObjectURL(file);
}

});

</script>

</body>
</html>