<?php
require_once 'includes/config.php';

$certificate = trim($_GET['certificate'] ?? '');
if(isset($_GET['code'])){
    $certificate = trim($_GET['code']);
}
$result = null;
$searched = false;

if(!empty($certificate)){

    $searched = true;

    $certificate = mysqli_real_escape_string($conn,$certificate);

    $query = mysqli_query($conn,"
    SELECT
    c.*,
    t.full_name,
    t.trainee_no,
    co.course_name

    FROM certificates c

    LEFT JOIN trainees t
    ON t.id=c.trainee_id

    LEFT JOIN courses co
    ON co.id=c.course_id

    WHERE
    c.certificate_no='$certificate'
    OR
    c.verification_code='$certificate'

    LIMIT 1
    ");

    if(mysqli_num_rows($query)>0){
        $result = mysqli_fetch_assoc($query);
    }
}
?>
<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Certificate Verification</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
box-sizing:border-box;
}

body{
margin:0;
background:#f4f6f9;
font-family:'Segoe UI',sans-serif;
}

.container{
max-width:900px;
margin:50px auto;
padding:20px;
}

.card{
background:white;
padding:30px;
border-radius:20px;
box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.logo{
text-align:center;
margin-bottom:20px;
}

.logo i{
font-size:70px;
color:#0d6efd;
}

.logo h1{
margin:10px 0;
color:#0d6efd;
}

.search-box{
display:flex;
gap:10px;
margin-top:20px;
}

.search-box input{
flex:1;
padding:15px;
border:1px solid #ddd;
border-radius:10px;
font-size:16px;
}

.btn{
padding:15px 25px;
border:none;
background:#0d6efd;
color:white;
border-radius:10px;
cursor:pointer;
font-size:16px;
}

.result{
margin-top:30px;
padding:25px;
border-radius:15px;
}

.valid{
background:#d1e7dd;
border-left:5px solid #198754;
}

.revoked{
background:#fff3cd;
border-left:5px solid #ffc107;
}

.invalid{
background:#f8d7da;
border-left:5px solid #dc3545;
}

.grid{
display:grid;
grid-template-columns:1fr 1fr;
gap:15px;
margin-top:20px;
}

.item{
background:white;
padding:15px;
border-radius:10px;
}

.item label{
display:block;
font-size:13px;
color:#666;
margin-bottom:5px;
}

.item strong{
font-size:16px;
}

.status{
padding:8px 15px;
border-radius:20px;
font-weight:bold;
display:inline-block;
}

.status-valid{
background:#198754;
color:white;
}

.status-revoked{
background:#dc3545;
color:white;
}

.footer{
text-align:center;
margin-top:30px;
color:#666;
}

@media(max-width:768px){

.search-box{
flex-direction:column;
}

.grid{
grid-template-columns:1fr;
}

}

</style>
</head>
<body>

<div class="container">

<div class="card">

<div class="logo">

<i class="fas fa-certificate"></i>

<h1>PETTECH ONLINE SERVICES</h1>

<p>Certificate Verification Portal</p>

</div>

<form method="GET">

<div class="search-box">

<input
type="text"
name="certificate"
placeholder="Enter Certificate Number or Verification Code"
value="<?= htmlspecialchars($certificate) ?>">

<button class="btn">
<i class="fas fa-search"></i>
 Verify
</button>

</div>

</form>

<?php if($searched): ?>

<?php if($result): ?>

<?php if(($result['verification_status'] ?? 'Valid')=='Valid'): ?>

<div class="result valid">

<h2>
<i class="fas fa-check-circle"></i>
 Certificate Verified
</h2>

<p>
This certificate is authentic and valid.
</p>

<div class="grid">

<div class="item">
<label>Certificate Number</label>
<strong>
<?= htmlspecialchars($result['certificate_no'] ?? '') ?>
</strong>
</div>

<div class="item">
<label>Verification Code</label>
<strong>
<?= htmlspecialchars($result['verification_code'] ?? '') ?>
</strong>
</div>

<div class="item">
<label>Trainee Number</label>
<strong>
<?= htmlspecialchars($result['trainee_no'] ?? '') ?>
</strong>
</div>

<div class="item">
<label>Certificate Holder</label>
<strong>
<?= htmlspecialchars($result['full_name'] ?? '') ?>
</strong>
</div>

<div class="item">
<label>Course</label>
<strong>
<?= htmlspecialchars($result['course_name'] ?? '') ?>
</strong>
</div>

<div class="item">
<label>Issue Date</label>
<strong>
<?= date('d F Y',strtotime($result['issue_date'])) ?>
</strong>
</div>

</div>

<br>

<span class="status status-valid">
VALID CERTIFICATE
</span>

</div>

<?php else: ?>

<div class="result revoked">

<h2>
<i class="fas fa-ban"></i>
 Certificate Revoked
</h2>

<p>
This certificate has been revoked and should not be accepted as valid.
</p>

<div class="grid">

<div class="item">
<label>Certificate Number</label>
<strong><?= htmlspecialchars($result['certificate_no'] ?? '') ?></strong>
</div>

<div class="item">
<label>Holder</label>
<strong><?= htmlspecialchars($result['full_name'] ?? '') ?></strong>
</div>

<div class="item">
<label>Course</label>
<strong><?= htmlspecialchars($result['course_name'] ?? '') ?></strong>
</div>

<div class="item">
<label>Status</label>
<strong>Revoked</strong>
</div>

</div>

<br>

<span class="status status-revoked">
REVOKED CERTIFICATE
</span>

</div>

<?php endif; ?>

<?php else: ?>

<div class="result invalid">

<h2>
<i class="fas fa-times-circle"></i>
 Certificate Not Found
</h2>

<p>
No matching certificate exists in our records.
</p>

</div>

<?php endif; ?>

<?php endif; ?>

</div>

<div class="footer">
© <?= date('Y') ?> PETTECH ONLINE SERVICES
</div>

</div>

</body>
</html>