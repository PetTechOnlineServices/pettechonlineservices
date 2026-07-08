<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$id = (int)($_GET['id'] ?? 0);

if($id<=0){
    header("Location:index.php");
    exit;
}

mysqli_query($conn,"
DELETE FROM assessments
WHERE id='$id'
");

$_SESSION['success']="Assessment deleted successfully.";

header("Location:index.php");
exit;
?> S