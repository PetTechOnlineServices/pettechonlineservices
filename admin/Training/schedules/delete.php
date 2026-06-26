<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){

    $_SESSION['error'] = "Invalid request.";

    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| CHECK IF SCHEDULE EXISTS
|--------------------------------------------------------------------------
*/

$check = mysqli_query($conn,"
SELECT id
FROM schedules
WHERE id='$id'
");

if(mysqli_num_rows($check)==0){

    $_SESSION['error'] = "Schedule not found.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DELETE SCHEDULE
|--------------------------------------------------------------------------
*/

$delete = mysqli_query($conn,"
DELETE FROM schedules
WHERE id='$id'
");

if($delete){

    $_SESSION['success'] =
    "Training schedule deleted successfully.";

}else{

    $_SESSION['error'] =
    "Failed to delete training schedule.";
}

header("Location:index.php");
exit;
?>