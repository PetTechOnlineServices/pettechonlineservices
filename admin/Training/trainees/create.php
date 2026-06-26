<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$message = '';

/*
|--------------------------------------------------------------------------
| GENERATE TRAINEE NUMBER
|--------------------------------------------------------------------------
*/
$trainee_no = 'TRN' . date('Y') . rand(1000,9999);

if(isset($_POST['save'])){

    $trainee_no   = mysqli_real_escape_string($conn,$_POST['trainee_no']);
    $full_name    = mysqli_real_escape_string($conn,$_POST['full_name']);
    $phone        = mysqli_real_escape_string($conn,$_POST['phone']);
    $email        = mysqli_real_escape_string($conn,$_POST['email']);
    $gender       = mysqli_real_escape_string($conn,$_POST['gender']);
    $id_number    = mysqli_real_escape_string($conn,$_POST['id_number']);
    $address      = mysqli_real_escape_string($conn,$_POST['address']);

    $check = mysqli_query($conn,"
        SELECT id
        FROM trainees
        WHERE trainee_no='$trainee_no'
    ");

    if(mysqli_num_rows($check)>0){

        $message = "
        <div class='alert danger'>
            Trainee number already exists.
        </div>";

    }else{

        $insert = mysqli_query($conn,"
            INSERT INTO trainees(
                trainee_no,
                full_name,
                phone,
                email,
                gender,
                id_number,
                address
            )
            VALUES(
                '$trainee_no',
                '$full_name',
                '$phone',
                '$email',
                '$gender',
                '$id_number',
                '$address'
            )
        ");

        if($insert){

            $_SESSION['success'] =
            'Trainee registered successfully.';

            header('Location:index.php');
            exit;

        }else{

            $message = "
            <div class='alert danger'>
                Failed to register trainee.
            </div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Add Trainee</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container{
max-width:1000px;
margin:auto;
}

.page-header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.page-header h2{
margin:0;
}

.card{
background:#fff;
padding:25px;
border-radius:15px;
box-shadow:0 3px 12px rgba(0,0,0,.08);
}

.row{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
}

.form-group{
margin-bottom:20px;
}

label{
display:block;
margin-bottom:8px;
font-weight:600;
}

input,
textarea,
select{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
font-size:15px;
}

textarea{
min-height:120px;
resize:vertical;
}

.btn{
padding:12px 20px;
border:none;
border-radius:8px;
cursor:pointer;
text-decoration:none;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.btn-secondary{
background:#6c757d;
color:white;
}

.alert{
padding:15px;
margin-bottom:20px;
border-radius:8px;
}

.success{
background:#d1e7dd;
color:#0f5132;
}

.danger{
background:#f8d7da;
color:#842029;
}

.actions{
display:flex;
gap:10px;
}

@media(max-width:768px){

.row{
grid-template-columns:1fr;
}

}

</style>

</head>

<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">

<div class="container">

<div class="page-header">

<h2>
<i class="fas fa-user-graduate"></i>
Register New Trainee
</h2>

<a href="index.php" class="btn btn-secondary">
<i class="fas fa-arrow-left"></i>
Back
</a>

</div>

<?= $message ?>

<div class="card">

<form method="POST">

<div class="row">

<div class="form-group">
<label>Trainee Number</label>

<input
type="text"
name="trainee_no"
value="<?= $trainee_no ?>"
readonly>

</div>

<div class="form-group">
<label>Full Name</label>

<input
type="text"
name="full_name"
required>

</div>

</div>

<div class="row">

<div class="form-group">
<label>Phone Number</label>

<input
type="text"
name="phone">

</div>

<div class="form-group">
<label>Email Address</label>

<input
type="email"
name="email">

</div>

</div>

<div class="row">

<div class="form-group">

<label>Gender</label>

<select name="gender" required>

<option value="">
Select Gender
</option>

<option value="Male">
Male
</option>

<option value="Female">
Female
</option>

</select>

</div>

<div class="form-group">

<label>ID Number</label>

<input
type="text"
name="id_number">

</div>

</div>

<div class="form-group">

<label>Address</label>

<textarea
name="address"
placeholder="Enter trainee address"></textarea>

</div>

<div class="actions">

<button
type="submit"
name="save"
class="btn btn-primary">

<i class="fas fa-save"></i>
Save Trainee

</button>

<a
href="index.php"
class="btn btn-secondary">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

</body>
</html>