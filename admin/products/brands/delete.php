<?php

require_once '../../../includes/config.php';

$id = (int)$_GET['id'];

/*
Prevent deletion if products use brand
*/

$check = $conn->prepare("
SELECT COUNT(*) total
FROM products
WHERE brand_id=?
");

$check->bind_param("i",$id);
$check->execute();

$total =
$check->get_result()
->fetch_assoc()['total'];

if($total > 0)
{

$_SESSION['error'] =
"Cannot delete brand. Products exist.";

header("Location:index.php");
exit;

}

$stmt = $conn->prepare("
SELECT logo
FROM brands
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$brand =
$stmt->get_result()->fetch_assoc();

if(
!empty($brand['logo']) &&
file_exists(
'../../uploads/brands/'.$brand['logo']
)
)
{
unlink(
'../../uploads/brands/'.$brand['logo']
);
}

$delete = $conn->prepare("
DELETE
FROM brands
WHERE id=?
");

$delete->bind_param("i",$id);
$delete->execute();

$_SESSION['success'] =
"Brand deleted.";

header("Location:index.php");
exit;