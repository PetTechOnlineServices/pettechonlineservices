<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT IFNULL(SUM(amount),0) total
FROM payments
"))['total'];

$payments = mysqli_query($conn,"
SELECT
p.*,
t.full_name,
t.trainee_no,
c.course_name

FROM payments p

LEFT JOIN trainees t
ON t.id=p.trainee_id

LEFT JOIN courses c
ON c.id=p.course_id

ORDER BY p.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Payments</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container{
max-width:1400px;
margin:auto;
}

.summary{
background:linear-gradient(135deg,#198754,#41d68a);
padding:25px;
border-radius:15px;
color:white;
margin-bottom:20px;
}

.summary h2{
margin:0;
font-size:40px;
}

.card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

.btn{
padding:10px 15px;
border:none;
border-radius:8px;
text-decoration:none;
}

.btn-primary{
background:#0d6efd;
color:white;
}

.btn-success{
background:#198754;
color:white;
}

.btn-warning{
background:#ffc107;
color:black;
}

.btn-danger{
background:#dc3545;
color:white;
}

table{
width:100%;
border-collapse:collapse;
}

table th{
background:#f8f9fa;
padding:12px;
text-align:left;
}

table td{
padding:12px;
border-bottom:1px solid #eee;
}

.badge{
background:#d1e7dd;
color:#0f5132;
padding:5px 10px;
border-radius:20px;
font-size:12px;
}

</style>
</head>
<body>

<div class="container">

<div class="summary">
<h2>KES <?= number_format($total,2) ?></h2>
<p>Total Revenue Collected</p>
</div>

<div class="card">

<div class="header">

<h2>
<i class="fas fa-money-bill-wave"></i>
Payments
</h2>

<a href="create.php"
class="btn btn-primary">

<i class="fas fa-plus"></i>
New Payment

</a>

</div>

<table>

<tr>
<th>#</th>
<th>Trainee</th>
<th>Course</th>
<th>Amount</th>
<th>Method</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php
$n=1;

while($row=mysqli_fetch_assoc($payments)):
?>

<tr>

<td><?= $n++ ?></td>

<td>
<?= htmlspecialchars($row['full_name']) ?>
</td>

<td>
<?= htmlspecialchars($row['course_name']) ?>
</td>

<td>
KES <?= number_format($row['amount'],2) ?>
</td>

<td>
<span class="badge">
<?= $row['payment_method'] ?>
</span>
</td>

<td>
<?= $row['payment_date'] ?>
</td>

<td>

<a href="view.php?id=<?= $row['id'] ?>"
class="btn btn-success">
<i class="fas fa-eye"></i>
</a>

<a href="edit.php?id=<?= $row['id'] ?>"
class="btn btn-warning">
<i class="fas fa-edit"></i>
</a>

<a href="receipt.php?id=<?= $row['id'] ?>"
class="btn btn-primary">
<i class="fas fa-print"></i>
</a>

<a href="delete.php?id=<?= $row['id'] ?>"
class="btn btn-danger"
onclick="return confirm('Delete payment?')">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>