<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';

require_once '../../includes/permissions.php';
if(
!hasPermission('users.delete')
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
| CHECK USER ID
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
| PREVENT SELF DELETE
|--------------------------------------------------------------------------
*/

if($id == $_SESSION['user_id'])
{
    $_SESSION['error'] =
    "You cannot delete your own account.";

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
| DELETE USER
|--------------------------------------------------------------------------
*/

$delete = $conn->prepare("
DELETE FROM users
WHERE id = ?
");

$delete->bind_param("i", $id);

if($delete->execute())
{

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LOG
    |--------------------------------------------------------------------------
    */

    if(isset($_SESSION['user_id']))
    {

        $activity =
        "Deleted User ID: ".$id;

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

    $_SESSION['success'] =
    "User deleted successfully.";

}
else
{

    $_SESSION['error'] =
    "Failed to delete user.";

}

header("Location: index.php");
exit;

?>