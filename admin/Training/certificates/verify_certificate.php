<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$total = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM certificates
"))['total'];

$valid = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM certificates
WHERE verification_status='Valid'
"))['total'];

$revoked = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM certificates
WHERE verification_status='Revoked'
"))['total'];

$search = $_GET['search'] ?? '';

$where = '';

if(!empty($search)){

    $search = mysqli_real_escape_string($conn,$search);

    $where = "
    WHERE
    c.certificate_no LIKE '%$search%'
    OR
    c.verification_code LIKE '%$search%'
    OR
    t.full_name LIKE '%$search%'
    ";
}

$certificates = mysqli_query($conn,"
SELECT
c.*,
t.full_name,
co.course_name

FROM certificates c

LEFT JOIN trainees t
ON t.id=c.trainee_id

LEFT JOIN courses co
ON co.id=c.course_id

$where

ORDER BY c.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Certificate Verification</title>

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

.cards{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px;
margin-bottom:20px;
}

.card{
padding:25px;
border-radius:15px;
color:white;
}

.blue{
background:#0d6efd;
}

.green{
background:#198754;
}

.red{
background:#dc3545;
}

.card h2{
margin:0;
font-size:35px;
}

.white-card{
background:white;
padding:20px;
border-radius:15px;
box-shadow:0 3px 10px rgba(0,0,0,.08);
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
}

.badge-valid{
background:#d1e7dd;
color:#0f5132;
padding:5px 10px;
border-radius:20px;
}

.badge-revoked{
background:#f8d7da;
color:#842029;
padding:5px 10px;
border-radius:20px;
}

.btn{
padding:8px 14px;
border:none;
border-radius:8px;
text-decoration:none;
}

.btn-danger{
background:#dc3545;
color:white;
}

</style>
</head>
<body>

<div class="container">

<h2>
<i class="fas fa-shield-check"></i>
Certificate Verification Dashboard
</h2>

<div class="cards">

<div class="card blue">
<h2><?= $total ?></h2>
<p>Total Certificates</p>
</div>

<div class="card green">
<h2><?= $valid ?></h2>
<p>Valid Certificates</p>
</div>

<div class="card red">
<h2><?= $revoked ?></h2>
<p>Revoked Certificates</p>
</div>

</div>

<div class="white-card">

<form method="GET">

<input
type="text"
name="search"
placeholder="Certificate No, Code or Name"
value="<?= htmlspecialchars($search) ?>"
style="width:100%;padding:12px;margin-bottom:15px;">

</form>

<table>

<tr>
<th>#</th>
<th>Certificate No</th>
<th>Holder</th>
<th>Course</th>
<th>Verification Code</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$n=1;

while($row=mysqli_fetch_assoc($certificates)):
?>

<tr>

<td><?= $n++ ?></td>

<td><?= $row['certificate_no'] ?></td>

<td><?= htmlspecialchars($row['full_name']) ?></td>

<td><?= htmlspecialchars($row['course_name']) ?></td>

<td><?= $row['verification_code'] ?></td>

<td>

<?php if($row['verification_status']=='Valid'): ?>

<span class="badge-valid">
Valid
</span>

<?php else: ?>

<span class="badge-revoked">
Revoked
</span>

<?php endif; ?>

</td>

<td>

<?php if($row['verification_status']=='Valid'): ?>

<a href="revoke.php?id=<?= $row['id'] ?>"
class="btn btn-danger"
onclick="return confirm('Revoke certificate?')">
Revoke
</a>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

</body>
</html>