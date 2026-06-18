<?php
session_start();

require_once '../Includes/config.php';

$message = "";

if(isset($_POST['register']))
{
    $first_name = clean($_POST['first_name']);
    $last_name  = clean($_POST['last_name']);
    $username   = clean($_POST['username']);
    $email      = clean($_POST['email']);
    $phone      = clean($_POST['phone']);
    $password   = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // CUSTOMER ROLE (VERIFY THIS IN YOUR DB!)
    $role_id = 3;

    $status = "Active";

    if(
        empty($first_name) ||
        empty($last_name) ||
        empty($username) ||
        empty($email) ||
        empty($password)
    )
    {
        $message = "<div class='alert alert-danger'>All fields required</div>";
    }
    elseif($password !== $confirm_password)
    {
        $message = "<div class='alert alert-danger'>Passwords do not match</div>";
    }
    else
    {
        $check = $conn->prepare("
            SELECT id FROM users
            WHERE email = ? OR username = ?
        ");

        $check->bind_param("ss", $email, $username);
        $check->execute();
        $result = $check->get_result();

        if($result->num_rows > 0)
        {
            $message = "<div class='alert alert-danger'>User already exists</div>";
        }
        else
        {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users
                (
                    role_id,
                    first_name,
                    last_name,
                    username,
                    email,
                    phone,
                    password,
                    status
                )
                VALUES (?,?,?,?,?,?,?,?)
            ");

            $stmt->bind_param(
                "isssssss",
                $role_id,
                $first_name,
                $last_name,
                $username,
                $email,
                $phone,
                $hashed_password,
                $status
            );

            if($stmt->execute())
            {
                $message = "<div class='alert alert-success'>Registration successful</div>";
            }
            else
            {
                $message = "<div class='alert alert-danger'>Registration failed</div>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Customer Registration | PETTECH ONLINE SERVICES</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.register-card{
    border:none;
    border-radius:20px;
    overflow:hidden;
}

.card-header{
    background:linear-gradient(135deg,#0d6efd,#6610f2);
    padding:30px;
}

.logo-icon{
    font-size:60px;
    color:white;
}

.form-control{
    height:30px;
    border-radius:10px;
}

.btn-register{
    height:55px;
    border-radius:10px;
    font-size:18px;
    font-weight:600;
}

.input-group-text{
    border-radius:10px 0 0 10px;
}

.customer-badge{
    background:#e7f1ff;
    border-left:5px solid #0d6efd;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

.card{
    box-shadow:0 10px 30px rgba(0,0,0,.2);
}

.login-link{
    text-decoration:none;
    font-weight:600;
}

</style>

</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-lg-7 col-md-9">

<div class="card register-card">

<div class="card-header text-center text-white">

<i class="fas fa-paw logo-icon"></i>

<h2 class="mt-3">
PETTECH ONLINE SERVICES
</h2>

<p class="mb-0">
Customer Registration Portal
</p>

</div>

<div class="card-body p-4">

<?php echo $message; ?>

<div class="customer-badge">

<i class="fas fa-user"></i>

<strong>Customer Account Registration</strong>

<br>

Create your customer account to access PETTECH services.

</div>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="fw-bold">
First Name
</label>

<input
type="text"
name="first_name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="fw-bold">
Last Name
</label>

<input
type="text"
name="last_name"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="fw-bold">
Username
</label>

<div class="input-group">

<span class="input-group-text">
<i class="fas fa-user"></i>
</span>

<input
type="text"
name="username"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="fw-bold">
Email Address
</label>

<div class="input-group">

<span class="input-group-text">
<i class="fas fa-envelope"></i>
</span>

<input
type="email"
name="email"
class="form-control"
required>

</div>

</div>

<div class="mb-3">

<label class="fw-bold">
Phone Number
</label>

<div class="input-group">

<span class="input-group-text">
<i class="fas fa-phone"></i>
</span>

<input
type="text"
name="phone"
class="form-control">

</div>

</div>

<div class="mb-3">

<label class="fw-bold">
Password
</label>

<div class="input-group">

<span class="input-group-text">
<i class="fas fa-lock"></i>
</span>

<input
type="password"
name="password"
id="password"
class="form-control"
required>

<button
type="button"
class="btn btn-outline-secondary"
onclick="togglePassword()">

<i class="fas fa-eye"></i>

</button>

</div>

</div>

<div class="mb-3">

<label class="fw-bold">
Confirm Password
</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<div class="form-check mb-4">

<input
class="form-check-input"
type="checkbox"
required>

<label class="form-check-label">

I agree to the Terms and Conditions

</label>

</div>

<button
type="submit"
name="register"
class="btn btn-success btn-register w-100">

<i class="fas fa-user-plus"></i>

 Create Account

</button>

</form>

<hr>

<div class="text-center">

Already have an account?

<a href="login.php" class="login-link">

Login Here

</a>

</div>

</div>

</div>

</div>

</div>

</div>

<script>

function togglePassword()
{
    let password =
    document.getElementById("password");

    if(password.type === "password")
    {
        password.type = "text";
    }
    else
    {
        password.type = "password";
    }
}

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
