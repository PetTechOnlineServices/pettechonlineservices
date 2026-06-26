<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';

require_once '../../includes/permissions.php';
if(
!hasPermission('users.view')
)
{
die('Access Denied');
}

if($_SESSION['role_name'] != 'Admin')
{
    header("Location: ../../auth/login.php");
    exit;
}

if(!isset($_GET['id']))
{
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT
        users.*,
        roles.role_name
    FROM users
    LEFT JOIN roles
    ON users.role_id = roles.id
    WHERE users.id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0)
{
    die("User not found.");
}

$user = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>View User | PETTECH ONLINE</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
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

.user-card{
    background:#fff;
    border-radius:15px;
    box-shadow:0 2px 15px rgba(0,0,0,.08);
    overflow:hidden;
}

.profile-header{
    background:linear-gradient(
        135deg,
        #0d6efd,
        #4e73df
    );
    color:white;
    text-align:center;
    padding:20px;
}

.avatar{
    width:120px;
    height:120px;
    border-radius:50%;
    background:white;
    color:#0d6efd;
    font-size:50px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:auto;
    margin-bottom:15px;
}

.info-row{
    padding:15px 25px;
    border-bottom:1px solid #eee;
}

.info-title{
    font-weight:600;
    color:#555;
}

.badge-active{
    background:#198754;
}

.badge-inactive{
    background:#dc3545;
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

            <i class="fas fa-user"></i>

            User Details

        </h2>

        <a href="index.php"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="user-card">

        <div class="profile-header">

            <div class="avatar">

                <i class="fas fa-user"></i>

            </div>

            <h3>

                <?= htmlspecialchars(
                    $user['first_name']
                    .' '.
                    $user['last_name']
                ); ?>

            </h3>

            <p>

                <?= htmlspecialchars(
                    $user['role_name']
                ); ?>

            </p>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                User ID
            </div>

            <div class="col-md-8">
                #<?= $user['id']; ?>
            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                First Name
            </div>

            <div class="col-md-8">
                <?= htmlspecialchars(
                    $user['first_name']
                ); ?>
            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                Last Name
            </div>

            <div class="col-md-8">
                <?= htmlspecialchars(
                    $user['last_name']
                ); ?>
            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                Username
            </div>

            <div class="col-md-8">
                <?= htmlspecialchars(
                    $user['username']
                ); ?>
            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                Email
            </div>

            <div class="col-md-8">
                <?= htmlspecialchars(
                    $user['email']
                ); ?>
            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                Phone
            </div>

            <div class="col-md-8">
                <?= htmlspecialchars(
                    $user['phone']
                ); ?>
            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                Role
            </div>

            <div class="col-md-8">
                <?= htmlspecialchars(
                    $user['role_name']
                ); ?>
            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                Status
            </div>

            <div class="col-md-8">

                <?php if($user['status']=='Active'): ?>

                    <span class="badge badge-active">

                        Active

                    </span>

                <?php else: ?>

                    <span class="badge badge-inactive">

                        Inactive

                    </span>

                <?php endif; ?>

            </div>

        </div>

        <div class="info-row row">

            <div class="col-md-4 info-title">
                Date Registered
            </div>

            <div class="col-md-8">
                <?= date(
                    "d M Y H:i A",
                    strtotime(
                        $user['created_at']
                    )
                ); ?>
            </div>

        </div>

    </div>

</div>

</body>

</html>