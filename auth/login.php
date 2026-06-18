<?php
session_start();

require_once '../Includes/config.php';

$message = "";

if(isset($_POST['login_btn']))
{
    // SAFE INPUT
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    // VALIDATION
    if(empty($login) || empty($password))
    {
        $message = "<div class='alert alert-danger'>Fill all fields</div>";
    }
    else
    {
        // LOGIN QUERY (SAFE VERSION)
        $stmt = $conn->prepare("
            SELECT users.*, roles.role_name
            FROM users
            LEFT JOIN roles ON users.role_id = roles.id
            WHERE users.email = ?
            OR users.username = ?
            LIMIT 1
        ");

        if(!$stmt)
        {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("ss", $login, $login);

        if(!$stmt->execute())
        {
            die("Execute failed: " . $stmt->error);
        }

        $result = $stmt->get_result();

        if($result->num_rows > 0)
        {
            $user = $result->fetch_assoc();

            // PASSWORD CHECK
            if(password_verify($password, $user['password']))
            {
                // STATUS CHECK
                if(isset($user['status']) && $user['status'] !== 'Active')
                {
                    $message = "<div class='alert alert-danger'>Account inactive</div>";
                }
                else
                {
                    // SESSION
                    $_SESSION['user_id']   = $user['id'];
                    $_SESSION['role_id']   = $user['role_id'];
                    $_SESSION['role_name'] = $user['role_name'] ?? 'Customer';
                    $_SESSION['username']  = $user['username'];
                    $_SESSION['full_name'] = $user['first_name'] . ' ' . $user['last_name'];

                    // REDIRECT BY ROLE
                    $role = strtolower($user['role_name']);

                    switch($role)
                    {
                        case 'admin':
                            header("Location: ../admin/dashboard.php");
                            exit;

                        case 'staff':
                            header("Location: ../staff/dashboard.php");
                            exit;

                        case 'trainer':
                            header("Location: ../trainer/dashboard.php");
                            exit;

                        default:
                            header("Location: ../customer/dashboard.php");
                            exit;
                    }
                }
            }
            else
            {
                $message = "<div class='alert alert-danger'>Invalid password</div>";
            }
        }
        else
        {
            $message = "<div class='alert alert-danger'>Account not found</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | PETTECH ONLINE SERVICES</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>
body{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#f4f6f9;
}

.card{
    border:none;
    border-radius:15px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
}

.card-header{
    background:linear-gradient(135deg,#0d6efd,#6610f2);
    color:white;
    text-align:center;
    padding:25px;
}

.form-control{
    height:50px;
    border-radius:10px;
}

.btn{
    height:50px;
    border-radius:10px;
}
</style>

</head>

<body>

<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card">

<div class="card-header">
    <img src="../asset/image/logo.jpeg" alt="Logo" class="mb-2" style="width: 50px; border: radius 10px;">
    <h3>PETTECH LOGIN</h3>
    <p>Welcome back</p>
</div>

<div class="card-body p-4">

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Email or Username</label>
<input type="text" name="login"class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<div class="form-check mb-3">
<input type="checkbox" name="remember" class="form-check-input">
<label class="form-check-label">Remember Me</label>
</div>

<button type="submit" name="login_btn"class="btn btn-primary w-100">
    Login
</button>

</form>

</div>

</div>

</div>
</div>
</div>

</body>
</html>