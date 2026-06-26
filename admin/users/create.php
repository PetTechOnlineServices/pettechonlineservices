<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';

require_once '../../includes/permissions.php';
if(
!hasPermission('users.create')
)
{
die('Access Denied');
}

if($_SESSION['role_name'] != 'Admin')
{
    header("Location: ../../auth/login.php");
    exit;
}

$message = "";

/*
|--------------------------------------------------------------------------
| GET ROLES
|--------------------------------------------------------------------------
*/

$roles = $conn->query("
    SELECT *
    FROM roles
    ORDER BY role_name ASC
");

/*
|--------------------------------------------------------------------------
| CREATE USER
|--------------------------------------------------------------------------
*/

if(isset($_POST['create_user']))
{

    $role_id    = (int)$_POST['role_id'];
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $password   = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(
        empty($first_name) ||
        empty($last_name) ||
        empty($username) ||
        empty($email) ||
        empty($password)
    )
    {
        $message = '
        <div class="alert alert-danger">
            Please fill all required fields.
        </div>';
    }

    elseif($password != $confirm_password)
    {
        $message = '
        <div class="alert alert-danger">
            Passwords do not match.
        </div>';
    }

    else
    {

        $check = $conn->prepare("
            SELECT id
            FROM users
            WHERE username = ?
            OR email = ?
        ");

        $check->bind_param(
            "ss",
            $username,
            $email
        );

        $check->execute();

        $result = $check->get_result();

        if($result->num_rows > 0)
        {
            $message = '
            <div class="alert alert-danger">
                Username or Email already exists.
            </div>';
        }
        else
        {

            $hashed_password =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $status = "Active";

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
                VALUES
                (
                    ?,?,?,?,?,?,?,?
                )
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

                $message = '
                <div class="alert alert-success">
                    User created successfully.
                </div>';

            }
            else
            {

                $message = '
                <div class="alert alert-danger">
                    Failed to create user.
                </div>';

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

<title>Create User | PETTECH ONLINE</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
}

.card{
    border:none;
    border-radius:15px;
}

</style>

</head>

<body>
<?php include '../admin_sidebar.php'; ?>
<div class="container py-5">

<div class="row justify-content-center">

<div class="col-lg-8">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4 class="mb-0">

<i class="fas fa-user-plus"></i>

Create New User

</h4>

</div>

<div class="card-body">

<?php echo $message; ?>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

First Name

</label>

<input
type="text"
name="first_name"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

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

<label class="form-label">

Role

</label>

<select
name="role_id"
class="form-select"
required>

<option value="">

Select Role

</option>

<?php while($role = $roles->fetch_assoc()): ?>

<option value="<?= $role['id']; ?>">

<?= $role['role_name']; ?>

</option>

<?php endwhile; ?>

</select>

</div>

<div class="mb-3">

<label class="form-label">

Username

</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Email Address

</label>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<div class="mb-3">

<label class="form-label">

Phone Number

</label>

<input
type="text"
name="phone"
class="form-control">

</div>

<div class="row">

<div class="col-md-6 mb-3">

<label class="form-label">

Password

</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<div class="col-md-6 mb-3">

<label class="form-label">

Confirm Password

</label>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

</div>

<div class="d-flex justify-content-between">

<a
href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

<button
type="submit"
name="create_user"
class="btn btn-primary">

<i class="fas fa-save"></i>

Create User

</button>

</div>

</form>

</div>

</div>

</div>

</div>

</div>

</body>
</html>