<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if(
    !hasPermission('products.manage')
)
{
    die("Access Denied");
}

$message = '';

$products = $conn->query("
SELECT id, product_name, quantity
FROM products
ORDER BY product_name ASC
");

if(isset($_POST['stock_out']))
{

    $product_id = (int)$_POST['product_id'];

    $quantity_removed = (int)$_POST['quantity'];

    $notes = trim($_POST['notes']);

    if($quantity_removed <= 0)
    {

        $message =
        '<div class="alert alert-danger">
        Quantity must be greater than zero.
        </div>';

    }
    else
    {

        $stmt = $conn->prepare("
        SELECT quantity, product_name
        FROM products
        WHERE id=?
        ");

        $stmt->bind_param("i",$product_id);
        $stmt->execute();

        $product =
        $stmt->get_result()->fetch_assoc();

        if($product)
        {

            if(
                $quantity_removed >
                $product['quantity']
            )
            {

                $message =
                '<div class="alert alert-danger">
                Insufficient stock available.
                </div>';

            }
            else
            {

                $new_stock =
                $product['quantity']
                -
                $quantity_removed;

                /*
                |--------------------------------------------------------------------------
                | UPDATE PRODUCT STOCK
                |--------------------------------------------------------------------------
                */

                $update = $conn->prepare("
                UPDATE products
                SET quantity=?
                WHERE id=?
                ");

                $update->bind_param(
                    "ii",
                    $new_stock,
                    $product_id
                );

                if($update->execute())
                {

                    /*
                    |--------------------------------------------------------------------------
                    | STOCK MOVEMENT
                    |--------------------------------------------------------------------------
                    */

                    $movement =
                    $conn->prepare("
                    INSERT INTO stock_movements
                    (
                        product_id,
                        movement_type,
                        quantity,
                        notes,
                        created_by
                    )
                    VALUES
                    (
                        ?,
                        'Stock Out',
                        ?,
                        ?,
                        ?
                    )
                    ");

                    $movement->bind_param(
                        "iisi",
                        $product_id,
                        $quantity_removed,
                        $notes,
                        $_SESSION['user_id']
                    );

                    $movement->execute();

                    /*
                    |--------------------------------------------------------------------------
                    | ACTIVITY LOG
                    |--------------------------------------------------------------------------
                    */

                    try
                    {

                        $activity =
                        "Stock Out: ".
                        $product['product_name'].
                        " -".$quantity_removed;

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
                    catch(Exception $e){}

                    $_SESSION['success'] =
                    "Stock removed successfully.";

                    header("Location:index.php");
                    exit;

                }

            }

        }

    }

}

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1">

<title>Stock Out</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
rel="stylesheet">

<style>

body{
background:#f4f7fc;
}

.main-content{
margin-left:260px;
padding:25px;
}

.card{
border:none;
border-radius:15px;
box-shadow:0 2px 15px rgba(0,0,0,.08);
}

.card-header{
background:#dc3545;
color:white;
}

@media(max-width:991px){

.main-content{
margin-left:0;
}

}

</style>

</head>

<body>

<?php include '../admin_sidebar.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between mb-4">

<h2>

<i class="fas fa-minus-circle"></i>

Stock Out

</h2>

<a
href="index.php"
class="btn btn-secondary">

Back

</a>

</div>

<?= $message ?>

<div class="card">

<div class="card-header">

<h4 class="mb-0">

Remove Inventory

</h4>

</div>

<div class="card-body">

<form method="POST">

<div class="mb-3">

<label>

Select Product

</label>

<select
name="product_id"
class="form-select"
required>

<option value="">
Choose Product
</option>

<?php while($row = $products->fetch_assoc()): ?>

<option
value="<?= $row['id']; ?>">

<?= htmlspecialchars($row['product_name']); ?>

(Current Stock:
<?= $row['quantity']; ?>)

</option>

<?php endwhile; ?>

</select>

</div>

<div class="mb-3">

<label>

Quantity To Remove

</label>

<input
type="number"
name="quantity"
class="form-control"
required>

</div>

<div class="mb-3">

<label>

Reason / Notes

</label>

<textarea
name="notes"
class="form-control"
rows="4"></textarea>

</div>

<button
type="submit"
name="stock_out"
class="btn btn-danger">

<i class="fas fa-minus-circle"></i>

Remove Stock

</button>

</form>

</div>

</div>

</div>

</body>

</html>