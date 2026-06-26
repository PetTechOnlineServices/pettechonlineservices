<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';

require_once '../../includes/permissions.php';
if(
!hasPermission('users.deactivate')
)
{
die('Access Denied');
}

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/

if($_SESSION['role_name'] != 'Admin')
{
    header("Location: ../../auth/login.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| CHECK ID
|--------------------------------------------------------------------------
*/

if(!isset($_GET['id']))
{
    header("Location: index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| PREVENT SELF DEACTIVATION
|--------------------------------------------------------------------------
*/

if($id == $_SESSION['user_id'])
{
    $_SESSION['error'] =
    "You cannot deactivate your own account.";

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| CHECK USER EXISTS
|--------------------------------------------------------------------------
*/

$check = $conn->prepare("
SELECT id
FROM users
WHERE id = ?
");

$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();

if($result->num_rows == 0)
{
    $_SESSION['error'] =
    "User not found.";

    header("Location: index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DEACTIVATE USER
|--------------------------------------------------------------------------
*/

$update = $conn->prepare("
UPDATE users
SET status='Inactive'
WHERE id=?
");

$update->bind_param("i", $id);

if($update->execute())
{

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LOG (OPTIONAL)
    |--------------------------------------------------------------------------
    */

    try
    {

        $activity =
        "Deactivated User ID: ".$id;

        $log = $conn->prepare("
        INSERT INTO activity_logs
        (
            user_id,
            activity
        )
        VALUES
        (
            ?,?
        )
        ");

        $log->bind_param(
            "is",
            $_SESSION['user_id'],
            $activity
        );

        $log->execute();

    }
    catch(Exception $e)
    {
        // Ignore if activity_logs table doesn't exist
    }

    $_SESSION['success'] =
    "User deactivated successfully.";

}
else
{

    $_SESSION['error'] =
    "Failed to deactivate user.";

}

header("Location: index.php");
exit;

?>