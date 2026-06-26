<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(!hasPermission('manage_services'))
{
    die("Access Denied");
}

if(!isset($_GET['id']))
{
    $_SESSION['error'] = "Invalid Service.";
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| GET SERVICE
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT *
FROM services
WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$service = $stmt->get_result()->fetch_assoc();

if(!$service)
{
    $_SESSION['error'] = "Service not found.";
    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DELETE IMAGE
|--------------------------------------------------------------------------
*/

if(
    !empty($service['image']) &&
    file_exists(
        "../../uploads/services/" .
        $service['image']
    )
)
{
    unlink(
        "../../uploads/services/" .
        $service['image']
    );
}

/*
|--------------------------------------------------------------------------
| DELETE SERVICE
|--------------------------------------------------------------------------
*/

$delete = $conn->prepare("
DELETE FROM services
WHERE id = ?
");

$delete->bind_param("i", $id);

if($delete->execute())
{

    $_SESSION['success'] =
    "Service deleted successfully.";

}
else
{

    $_SESSION['error'] =
    "Failed to delete service.";

}

header("Location:index.php");
exit;