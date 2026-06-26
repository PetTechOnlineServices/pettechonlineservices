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
| CHECK COURSE EXISTS
|--------------------------------------------------------------------------
*/

$course = mysqli_query($conn,"
SELECT id,course_name
FROM courses
WHERE id='$id'
");

if(mysqli_num_rows($course)==0){

    $_SESSION['error'] = "Course not found.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| CHECK ENROLLMENTS
|--------------------------------------------------------------------------
*/

$enrollments = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM enrollments
WHERE course_id='$id'
")
);

if($enrollments['total'] > 0){

    $_SESSION['error'] =
    "Cannot delete this course because trainees are already enrolled.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| CHECK SCHEDULES
|--------------------------------------------------------------------------
*/

$schedules = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM schedules
WHERE course_id='$id'
")
);

if($schedules['total'] > 0){

    $_SESSION['error'] =
    "Cannot delete this course because training schedules exist.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| CHECK ASSESSMENTS
|--------------------------------------------------------------------------
*/

$assessments = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessments
WHERE course_id='$id'
")
);

if($assessments['total'] > 0){

    $_SESSION['error'] =
    "Cannot delete this course because assessments are attached.";

    header("Location:index.php");
    exit;
}

/*
|--------------------------------------------------------------------------
| DELETE COURSE
|--------------------------------------------------------------------------
*/

$delete = mysqli_query($conn,"
DELETE FROM courses
WHERE id='$id'
");

if($delete){

    $_SESSION['success'] =
    "Course deleted successfully.";

}else{

    $_SESSION['error'] =
    "Failed to delete course.";
}

header("Location:index.php");
exit;
?>