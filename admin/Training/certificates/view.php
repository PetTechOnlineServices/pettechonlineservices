<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"
SELECT
c.*,
t.full_name,
t.trainee_no,
t.phone,
t.email,
co.course_name,
co.course_code

FROM certificates c

LEFT JOIN trainees t
ON t.id = c.trainee_id

LEFT JOIN courses co
ON co.id = c.course_id

WHERE c.id='$id'
");

if(mysqli_num_rows($query)==0){
    die("Certificate not found.");
}

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Certificate Details</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.container{
    max-width:1200px;
    margin:auto;
}

.card{
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.title{
    font-size:24px;
    font-weight:bold;
}

.grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:20px;
}

.info{
    padding:15px;
    background:#f8f9fa;
    border-radius:10px;
}

.info label{
    font-size:13px;
    color:#666;
    display:block;
    margin-bottom:5px;
}

.info strong{
    font-size:16px;
}

.badge-valid{
    background:#d1e7dd;
    color:#0f5132;
    padding:8px 15px;
    border-radius:20px;
    font-weight:bold;
}

.badge-revoked{
    background:#f8d7da;
    color:#842029;
    padding:8px 15px;
    border-radius:20px;
    font-weight:bold;
}

.actions{
    margin-top:25px;
    display:flex;
    flex-wrap:wrap;
    gap:10px;
}

.btn{
    padding:12px 18px;
    border:none;
    border-radius:8px;
    text-decoration:none;
    color:white;
    display:inline-block;
}

.btn-primary{
    background:#0d6efd;
}

.btn-success{
    background:#198754;
}

.btn-warning{
    background:#ffc107;
    color:black;
}

.btn-danger{
    background:#dc3545;
}

.btn-dark{
    background:#212529;
}

.certificate-preview{
    margin-top:25px;
    padding:40px;
    text-align:center;
    border:3px solid #d4af37;
    border-radius:15px;
    background:white;
}

.certificate-preview h1{
    color:#0d6efd;
    margin-bottom:15px;
}

.certificate-preview h2{
    margin:20px 0;
}

.certificate-preview p{
    font-size:16px;
}

@media(max-width:768px){

.grid{
    grid-template-columns:1fr;
}

.actions{
    flex-direction:column;
}

}

</style>
</head>
<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">
<div class="container">

<div class="card">

<div class="header">

<div class="title">
<i class="fas fa-certificate"></i>
Certificate Details
</div>

<?php if($row['verification_status']=='Valid'): ?>

<span class="badge-valid">
VALID CERTIFICATE
</span>

<?php else: ?>

<span class="badge-revoked">
REVOKED CERTIFICATE
</span>

<?php endif; ?>

</div>

<div class="grid">

<div class="info">
<label>Certificate Number</label>
<strong><?= htmlspecialchars($row['certificate_no']) ?></strong>
</div>

<div class="info">
<label>Verification Code</label>
<strong><?= htmlspecialchars($row['verification_code']) ?></strong>
</div>

<div class="info">
<label>Trainee Number</label>
<strong><?= htmlspecialchars($row['trainee_no']) ?></strong>
</div>

<div class="info">
<label>Trainee Name</label>
<strong><?= htmlspecialchars($row['full_name']) ?></strong>
</div>

<div class="info">
<label>Phone</label>
<strong><?= htmlspecialchars($row['phone']) ?></strong>
</div>

<div class="info">
<label>Email</label>
<strong><?= htmlspecialchars($row['email']) ?></strong>
</div>

<div class="info">
<label>Course Code</label>
<strong><?= htmlspecialchars($row['course_code']) ?></strong>
</div>

<div class="info">
<label>Course Name</label>
<strong><?= htmlspecialchars($row['course_name']) ?></strong>
</div>

<div class="info">
<label>Issue Date</label>
<strong><?= date('d M Y',strtotime($row['issue_date'])) ?></strong>
</div>

<div class="info">
<label>Status</label>
<strong><?= htmlspecialchars($row['verification_status']) ?></strong>
</div>

</div>

<div class="certificate-preview">

<h1>PETTECH ONLINE SERVICES</h1>

<h3>CERTIFICATE OF COMPLETION</h3>

<p>This certificate is awarded to</p>

<h2>
<?= strtoupper(htmlspecialchars($row['full_name'])) ?>
</h2>

<p>
For successfully completing
<strong><?= htmlspecialchars($row['course_name']) ?></strong>
</p>

<p>
Certificate No:
<strong><?= htmlspecialchars($row['certificate_no']) ?></strong>
</p>

<p>
Issued:
<strong>
<?= date('d F Y',strtotime($row['issue_date'])) ?>
</strong>
</p>

</div>

<div class="actions">

<a href="print.php?id=<?= $row['id'] ?>"
class="btn btn-primary">
<i class="fas fa-print"></i>
 Print Certificate
</a>

<a href="verify_certificate.php"
class="btn btn-success">
<i class="fas fa-shield-check"></i>
 Verification Dashboard
</a>

<?php if($row['verification_status']=='Valid'): ?>

<a href="revoke.php?id=<?= $row['id'] ?>"
class="btn btn-danger"
onclick="return confirm('Revoke this certificate?')">
<i class="fas fa-ban"></i>
 Revoke Certificate
</a>

<?php else: ?>

<a href="activate.php?id=<?= $row['id'] ?>"
class="btn btn-warning"
onclick="return confirm('Restore certificate validity?')">
<i class="fas fa-check-circle"></i>
 Verify / Activate
</a>

<?php endif; ?>

<a href="index.php"
class="btn btn-dark">
<i class="fas fa-arrow-left"></i>
 Back
</a>

</div>

</div>

</div>

</body>
</html>