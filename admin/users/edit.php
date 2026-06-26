<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';

require_once '../../includes/permissions.php';
if(
!hasPermission('users.edit')
)
{
die('Access Denied');
}

if($_SESSION['role_name'] != 'Admin')
{
    header("Location: ../../auth/login.php");
    exit;
}

$message = '';

if(!isset($_GET['id']))
{
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| FETCH USER
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT *
FROM users
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0)
{
    die("User not found");
}

$user = $result->fetch_assoc();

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
| UPDATE USER
|--------------------------------------------------------------------------
*/

if(isset($_POST['update_user']))
{

    $role_id    = (int)$_POST['role_id'];

    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);

    $username   = trim($_POST['username']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);

    $status     = $_POST['status'];

    if(
        empty($first_name) ||
        empty($last_name) ||
        empty($username) ||
        empty($email)
    )
    {
        $message = '
        <div class="alert alert-danger">
            All required fields must be filled.
        </div>';
    }
    else
    {

        /*
        |--------------------------------------------------------------------------
        | CHECK DUPLICATES
        |--------------------------------------------------------------------------
        */

        $check = $conn->prepare("
        SELECT id
        FROM users
        WHERE
        (
            username=?
            OR email=?
        )
        AND id != ?
        ");

        $check->bind_param(
            "ssi",
            $username,
            $email,
            $id
        );

        $check->execute();

        if($check->get_result()->num_rows > 0)
        {

            $message = '
            <div class="alert alert-danger">
                Username or Email already exists.
            </div>';

        }
        else
        {

            $update = $conn->prepare("
            UPDATE users
            SET

            role_id=?,
            first_name=?,
            last_name=?,
            username=?,
            email=?,
            phone=?,
            status=?

            WHERE id=?
            ");

            $update->bind_param(
                "issssssi",
                $role_id,
                $first_name,
                $last_name,
                $username,
                $email,
                $phone,
                $status,
                $id
            );

            if($update->execute())
            {

                $message = '
                <div class="alert alert-success">
                    User updated successfully.
                </div>';

                $stmt = $conn->prepare("
                SELECT *
                FROM users
                WHERE id=?
                ");

                $stmt->bind_param("i",$id);
                $stmt->execute();

                $user =
                $stmt->get_result()
                ->fetch_assoc();

            }
            else
            {

                $message = '
                <div class="alert alert-danger">
                    Failed to update user.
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

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Edit User</title>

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

.form-control,
.form-select{
height:48px;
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

<i class="fas fa-user-edit"></i>

Edit User

</h2>

<a
href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

User Information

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
value="<?= htmlspecialchars($user['first_name']); ?>"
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
value="<?= htmlspecialchars($user['last_name']); ?>"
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

<?php while($role = $roles->fetch_assoc()): ?>

<option
value="<?= $role['id']; ?>"

<?= ($role['id']==$user['role_id'])
? 'selected'
: ''; ?>>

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
value="<?= htmlspecialchars($user['username']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Email

</label>

<input
type="email"
name="email"
class="form-control"
value="<?= htmlspecialchars($user['email']); ?>"
required>

</div>

<div class="mb-3">

<label class="form-label">

Phone

</label>

<input
type="text"
name="phone"
class="form-control"
value="<?= htmlspecialchars($user['phone']); ?>">

</div>

<div class="mb-4">

<label class="form-label">

Status

</label>

<select
name="status"
class="form-select">

<option
value="Active"

<?= ($user['status']=='Active')
? 'selected'
: ''; ?>>

Active

</option>

<option
value="Inactive"

<?= ($user['status']=='Inactive')
? 'selected'
: ''; ?>>

Inactive

</option>

</select>

</div>

<div class="d-flex justify-content-end">

<button
type="submit"
name="update_user"
class="btn btn-primary">

<i class="fas fa-save"></i>

Update User

</button>

</div>

</form>

</div>

</div>

</div>

</body>

</html>