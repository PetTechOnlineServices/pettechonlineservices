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

$sql = "

SELECT

sm.*,

p.product_name

FROM stock_movements sm

LEFT JOIN products p
ON sm.product_id = p.id

LEFT JOIN users u
ON sm.created_by = u.id

ORDER BY sm.created_at DESC

";

$movements = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Stock Movements</title>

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
overflow:hidden;
}

.card-header{
background:#0d6efd;
color:white;
padding:18px;
}

.badge-in{
background:#198754;
}

.badge-out{
background:#dc3545;
}

.search-box{
max-width:350px;
}

.table th{
white-space:nowrap;
}

@media(max-width:991px){

.main-content{
margin-left:0;
padding:15px;
}

}

</style>

</head>

<body>

<?php include '../admin_sidebar.php'; ?>

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>

<i class="fas fa-history"></i>

Stock Movements

</h2>

<div>

<a href="stock_in.php"
class="btn btn-success">

<i class="fas fa-plus"></i>
Stock In

</a>

<a href="stock_out.php"
class="btn btn-danger">

<i class="fas fa-minus"></i>
Stock Out

</a>

<a href="index.php"
class="btn btn-secondary">

Back

</a>

</div>

</div>

<div class="card">

<div class="card-header d-flex justify-content-between align-items-center">

<h5 class="mb-0">

Inventory Movement History

</h5>

<input
type="text"
id="searchInput"
class="form-control search-box"
placeholder="Search movements...">

</div>

<div class="table-responsive">

<table
class="table table-hover align-middle mb-0"
id="movementTable">

<thead class="table-light">

<tr>

<th>ID</th>

<th>Product</th>

<th>Movement</th>

<th>Quantity</th>

<th>Notes</th>

<th>User</th>

<th>Date</th>

</tr>

</thead>

<tbody>

<?php while($row = $movements->fetch_assoc()): ?>

<tr>

<td>
#<?= $row['id']; ?>
</td>

<td>

<strong>

<?= htmlspecialchars($row['product_name']); ?>

</strong>

</td>

<td>

<?php if($row['movement_type']=='Stock In'): ?>

<span class="badge badge-in">

Stock In

</span>

<?php else: ?>

<span class="badge badge-out">

Stock Out

</span>

<?php endif; ?>

</td>

<td>

<?= number_format($row['quantity']); ?>

</td>

<td>

<?= htmlspecialchars($row['notes']); ?>

</td>

<td>

<?= htmlspecialchars($row['full_name'] ?? 'System'); ?>

</td>

<td>

<?= date(
'd M Y h:i A',
strtotime($row['created_at'])
); ?>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>

<script>

const searchInput =
document.getElementById('searchInput');

searchInput.addEventListener('keyup', function(){

let value =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
'#movementTable tbody tr'
);

rows.forEach(row => {

row.style.display =
row.innerText.toLowerCase().includes(value)

? ''

: 'none';

});

});

</script>

</body>

</html>