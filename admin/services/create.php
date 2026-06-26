<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
    !hasPermission('manage_services') &&
    !hasPermission('admin')
){
    die("Access Denied");
}

$message = '';

if(isset($_POST['save_service']))
{

    $service_name = trim($_POST['service_name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $status = $_POST['status'];

    $image = '';

    /*
    |--------------------------------------------------------------------------
    | IMAGE UPLOAD
    |--------------------------------------------------------------------------
    */

    if(
        isset($_FILES['image']) &&
        $_FILES['image']['error'] == 0
    ){

        $allowed = ['jpg','jpeg','png','webp'];

        $ext = strtolower(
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
                '../../uploads/services/'.$image
            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | INSERT SERVICE
    |--------------------------------------------------------------------------
    */

    $stmt = $conn->prepare("
    INSERT INTO services
    (
        service_name,
        category,
        description,
        price,
        image,
        status
    )
    VALUES
    (
        ?,?,?,?,?,?
    )
    ");

    $stmt->bind_param(
        "sssdss",
        $service_name,
        $category,
        $description,
        $price,
        $image,
        $status
    );

    if($stmt->execute())
    {

        $_SESSION['success'] =
        "Service added successfully.";

        header("Location:index.php");
        exit;

    }
    else
    {

        $message =
        '<div class="alert alert-danger">
        Failed to add service.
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

<title>Add Service</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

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
background:#0d6efd;
color:white;
padding:18px;
}

.preview{
width:120px;
height:120px;
border-radius:10px;
object-fit:cover;
border:1px solid #ddd;
display:none;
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

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-plus-circle"></i>

Add Service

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

Service Information

</h4>

</div>

<div class="card-body">

<form
method="POST"
enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Service Name

</label>

<input
type="text"
name="service_name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Category

</label>

<select
name="category"
class="form-select"
required>

<option value="">

Select Category

</option>

<option>KRA Services</option>

<option>eTIMS Services</option>

<option>Web Design</option>

<option>Software Development</option>

<option>Computer Repair</option>

<option>Computer Training</option>

<option>Graphic Design</option>

<option>CV Writing</option>

<option>Typing Services</option>

<option>Digital Marketing</option>

<option>Project Writing</option>

<option>Proposal Writing</option>

</select>

</div>

</div>

<div class="mb-3">

<label class="form-label">

Description

</label>

<textarea
name="description"
rows="5"
class="form-control"></textarea>

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Price (KES)

</label>

<input
type="number"
step="0.01"
name="price"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Status

</label>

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

<div class="mb-3">

<label class="form-label">

Service Image

</label>

<input
type="file"
name="image"
id="imageInput"
class="form-control">

<img
id="preview"
class="preview">

</div>

<button
type="submit"
name="save_service"
class="btn btn-primary">

<i class="fas fa-save"></i>

Save Service

</button>

</form>

</div>

</div>

</div>

<script>

const imageInput =
document.getElementById('imageInput');

const preview =
document.getElementById('preview');

imageInput.addEventListener('change',function(){

const file =
this.files[0];

if(file)
{

preview.src =
URL.createObjectURL(file);

preview.style.display =
'block';

}

});

</script>

</body>

</html>