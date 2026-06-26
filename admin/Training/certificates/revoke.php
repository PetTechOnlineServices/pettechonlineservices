<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "Invalid certificate selected.";
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

/*
|--------------------------------------------------------------------------
| Check Certificate Exists
|--------------------------------------------------------------------------
*/
$check = mysqli_query($conn, "
SELECT id, certificate_no, verification_status
FROM certificates
WHERE id = '$id'
LIMIT 1
");

if (mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Certificate not found.";
    header("Location: index.php");
    exit;
}

$certificate = mysqli_fetch_assoc($check);

/*
|--------------------------------------------------------------------------
| Already Revoked?
|--------------------------------------------------------------------------
*/
if (($certificate['verification_status'] ?? '') == 'Revoked') {
    $_SESSION['error'] = "Certificate is already revoked.";
    header("Location: view.php?id=".$id);
    exit;
}

/*
|--------------------------------------------------------------------------
| Revoke Certificate
|--------------------------------------------------------------------------
*/
$update = mysqli_query($conn, "
UPDATE certificates
SET verification_status='Revoked'
WHERE id='$id'
");

if ($update) {

    $_SESSION['success'] =
    "Certificate ".$certificate['certificate_no']." has been revoked successfully.";

} else {

    $_SESSION['error'] =
    "Failed to revoke certificate.";

}

header("Location: view.php?id=".$id);
exit;
?>