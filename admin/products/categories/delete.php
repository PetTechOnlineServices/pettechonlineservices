<?php

require_once '../../../includes/config.php';

$id = (int)$_GET['id'];

/*
Check if category used
*/

$check = $conn->prepare("
SELECT COUNT(*) total
FROM products
WHERE category_id=?
");

$check->bind_param("i",$id);
$check->execute();

$total =
$check->get_result()
->fetch_assoc()['total'];

if($total > 0)
{

$_SESSION['error'] =
"Cannot delete category. Products exist.";

header("Location:index.php");
exit;

}

$delete = $conn->prepare("
DELETE
FROM product_categories
WHERE id=?
");

$delete->bind_param("i",$id);

$delete->execute();

$_SESSION['success'] =
"Category deleted.";

header("Location:index.php");
exit;