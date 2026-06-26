<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
    !hasPermission('products.delete') &&
    !hasPermission('products.manage')
)
{
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| CHECK PRODUCT ID
|--------------------------------------------------------------------------
*/

if(!isset($_GET['id']))
{
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| GET PRODUCT
|--------------------------------------------------------------------------
*/

$stmt = $conn->prepare("
SELECT *
FROM products
WHERE id=?
");

$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0)
{
    $_SESSION['error'] =
    "Product not found.";

    header("Location:index.php");
    exit;
}

$product = $result->fetch_assoc();

/*
|--------------------------------------------------------------------------
| DELETE IMAGE
|--------------------------------------------------------------------------
*/

if(
    !empty($product['image']) &&
    file_exists(
        '../../uploads/products/' .
        $product['image']
    )
)
{
    unlink(
        '../../uploads/products/' .
        $product['image']
    );
}

/*
|--------------------------------------------------------------------------
| DELETE PRODUCT
|--------------------------------------------------------------------------
*/

$delete = $conn->prepare("
DELETE FROM products
WHERE id=?
");

$delete->bind_param("i",$id);

if($delete->execute())
{

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LOG (OPTIONAL)
    |--------------------------------------------------------------------------
    */

    try
    {

        $activity =
        "Deleted Product: " .
        $product['product_name'];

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
    catch(Exception $e)
    {
        // Ignore if activity_logs table doesn't exist
    }

    $_SESSION['success'] =
    "Product deleted successfully.";

}
else
{

    $_SESSION['error'] =
    "Failed to delete product.";

}

header("Location:index.php");
exit;

?>