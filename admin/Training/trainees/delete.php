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
| CHECK IF TRAINEE EXISTS
|--------------------------------------------------------------------------
*/

$trainee = mysqli_query($conn,"
SELECT id, full_name
FROM trainees
WHERE id='$id'
");

if(mysqli_num_rows($trainee)==0){

    $_SESSION['error'] = "Trainee not found.";

    header("Location:index.php");
    exit;
}

$trainee = mysqli_fetch_assoc($trainee);

/*
|--------------------------------------------------------------------------
| CHECK ENROLLMENTS
|--------------------------------------------------------------------------
*/

$enrollments = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM enrollments
WHERE trainee_id='$id'
")
);

if($enrollments['total'] > 0){

    $_SESSION['error'] =
    "Cannot delete {$trainee['full_name']}. The trainee is enrolled in one or more courses.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DELETE TRAINEE
|--------------------------------------------------------------------------
*/

$delete = mysqli_query($conn,"
DELETE FROM trainees
WHERE id='$id'
");

if($delete){

    $_SESSION['success'] =
    "Trainee deleted successfully.";

}else{

    $_SESSION['error'] =
    "Failed to delete trainee.";
}

header("Location:index.php");
exit;
?>