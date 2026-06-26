<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$trainer = mysqli_query($conn,"
SELECT *
FROM trainers
WHERE id='$id'
");

if(mysqli_num_rows($trainer)==0){
    $_SESSION['error']="Trainer not found.";
    header("Location:index.php");
    exit;
}

$row = mysqli_fetch_assoc($trainer);

$message='';

if(isset($_POST['update'])){

    $trainer_no = mysqli_real_escape_string($conn,$_POST['trainer_no']);
    $full_name = mysqli_real_escape_string($conn,$_POST['full_name']);
    $phone = mysqli_real_escape_string($conn,$_POST['phone']);
    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $specialization = mysqli_real_escape_string($conn,$_POST['specialization']);
    $qualification = mysqli_real_escape_string($conn,$_POST['qualification']);

    $check = mysqli_query($conn,"
    SELECT id
    FROM trainers
    WHERE trainer_no='$trainer_no'
    AND id != '$id'
    ");

    if(mysqli_num_rows($check)>0){

        $message="
        <div class='alert danger'>
            Trainer number already exists.
        </div>";

    }else{

        $update=mysqli_query($conn,"
        UPDATE trainers SET
        trainer_no='$trainer_no',
        full_name='$full_name',
        phone='$phone',
        email='$email',
        specialization='$specialization',
        qualification='$qualification'
        WHERE id='$id'
        ");

        if($update){

            $_SESSION['success']=
            "Trainer updated successfully.";

            header("Location:index.php");
            exit;

        }else{

            $message="
            <div class='alert danger'>
                Failed to update trainer.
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

<title>Edit Trainer</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

.container{
max-width:900px;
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
font-weight:600;
margin-bottom:8px;
}

input{
width:100%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
font-size:15px;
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
<i class="fas fa-user-edit"></i>
Edit Trainer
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
<label>Trainer Number</label>
<input
type="text"
name="trainer_no"
value="<?= htmlspecialchars($row['trainer_no']) ?>"
required>
</div>

<div class="form-group">
<label>Full Name</label>
<input
type="text"
name="full_name"
value="<?= htmlspecialchars($row['full_name']) ?>"
required>
</div>

</div>

<div class="row">

<div class="form-group">
<label>Phone Number</label>
<input
type="text"
name="phone"
value="<?= htmlspecialchars($row['phone']) ?>">
</div>

<div class="form-group">
<label>Email Address</label>
<input
type="email"
name="email"
value="<?= htmlspecialchars($row['email']) ?>">
</div>

</div>

<div class="row">

<div class="form-group">
<label>Specialization</label>
<input
type="text"
name="specialization"
value="<?= htmlspecialchars($row['specialization']) ?>">
</div>

<div class="form-group">
<label>Qualification</label>
<input
type="text"
name="qualification"
value="<?= htmlspecialchars($row['qualification']) ?>">
</div>

</div>

<div class="actions">

<button
type="submit"
name="update"
class="btn btn-primary">

<i class="fas fa-save"></i>
Update Trainer

</button>

<a href="index.php"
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