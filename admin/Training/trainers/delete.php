<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| CHECK IF TRAINER EXISTS
|--------------------------------------------------------------------------
*/

$trainer = mysqli_query($conn,"
SELECT id, full_name
FROM trainers
WHERE id='$id'
");

if(mysqli_num_rows($trainer)==0){

    $_SESSION['error'] = "Trainer not found.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| CHECK ASSIGNED SCHEDULES
|--------------------------------------------------------------------------
*/

$schedules = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM schedules
WHERE trainer_id='$id'
")
);

if($schedules['total'] > 0){

    $_SESSION['error'] =
    "Cannot delete trainer. This trainer has assigned training sessions.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DELETE TRAINER
|--------------------------------------------------------------------------
*/

$delete = mysqli_query($conn,"
DELETE FROM trainers
WHERE id='$id'
");

if($delete){

    $_SESSION['success'] = "Trainer deleted successfully.";

}else{

    $_SESSION['error'] = "Failed to delete trainer.";
}

header("Location:index.php");
exit;
?>