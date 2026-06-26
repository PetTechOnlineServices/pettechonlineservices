<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

$message = '';

if(isset($_POST['generate'])){

    $trainee_id = (int)$_POST['trainee_id'];
    $course_id  = (int)$_POST['course_id'];
    $issue_date = $_POST['issue_date'];

    $year = date('Y');

    $last = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT id
    FROM certificates
    ORDER BY id DESC
    LIMIT 1
    "));

    $next_no = str_pad(($last['id'] ?? 0) + 1, 4, "0", STR_PAD_LEFT);

    $certificate_no = "CERT-$year-$next_no";

    $insert = mysqli_query($conn,"
    INSERT INTO certificates(
        trainee_id,
        course_id,
        certificate_no,
        issue_date
    )
    VALUES(
        '$trainee_id',
        '$course_id',
        '$certificate_no',
        '$issue_date'
    )
    ");

    if($insert){

        $_SESSION['success'] =
        "Certificate generated successfully.";

        header("Location:index.php");
        exit;

    }else{

        $message = "Failed to generate certificate.";
    }
}

$trainees = mysqli_query($conn,"
SELECT id, trainee_no, full_name
FROM trainees
ORDER BY full_name ASC
");

$courses = mysqli_query($conn,"
SELECT id, course_name
FROM courses
ORDER BY course_name ASC
");

$verification_code =
'PTT-' .
 strtoupper(substr(md5(uniqid()),0,10));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Generate Certificate</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{
    margin:0;
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

.container{
    max-width:1400px;
    margin:auto;
    padding:20px;
}

.grid{
    display:grid;
    grid-template-columns:400px 1fr;
    gap:25px;
}

.card{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.form-group{
    margin-bottom:20px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:600;
}

select,input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:10px;
    box-sizing:border-box;
}

.btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#0d6efd;
    color:white;
    font-size:16px;
    cursor:pointer;
}

.preview{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.certificate{
    min-height:750px;
    padding:60px;
    text-align:center;
    position:relative;
    background:
    linear-gradient(
    rgba(255,255,255,.96),
    rgba(255,255,255,.96)
    ),
    url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f');
    background-size:cover;
}

.ribbon{
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:10px;
    background:linear-gradient(90deg,#0d6efd,#198754,#ffc107);
}

.logo{
    font-size:70px;
    color:#0d6efd;
    margin-bottom:10px;
}

.org{
    font-size:32px;
    font-weight:bold;
    color:#0d6efd;
}

.title{
    font-size:42px;
    margin-top:30px;
    font-weight:bold;
    letter-spacing:3px;
}

.sub{
    margin-top:30px;
    font-size:18px;
    color:#666;
}

.name{
    margin-top:35px;
    font-size:40px;
    font-weight:bold;
    color:#111;
    border-bottom:3px solid #ddd;
    display:inline-block;
    padding-bottom:10px;
}

.course{
    margin-top:30px;
    font-size:26px;
    color:#198754;
    font-weight:bold;
}

.footer{
    margin-top:80px;
    display:flex;
    justify-content:space-between;
}

.sign{
    width:250px;
    border-top:2px solid #333;
    padding-top:10px;
}

.seal{
    width:130px;
    height:130px;
    border:8px solid gold;
    border-radius:50%;
    margin:auto;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
    font-weight:bold;
    color:goldenrod;
}

@media(max-width:1000px){

.grid{
    grid-template-columns:1fr;
}

.certificate{
    padding:30px;
}

}

</style>
</head>
<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">
<div class="container">

<h2>
<i class="fas fa-certificate"></i>
Generate Certificate
</h2>

<div class="grid">

<div class="card">

<form method="POST">

<div class="form-group">
<label>Trainee</label>

<select name="trainee_id" required>
<option value="">Select Trainee</option>

<?php while($t=mysqli_fetch_assoc($trainees)): ?>
<option value="<?= $t['id'] ?>">
<?= $t['trainee_no'] ?> - <?= $t['full_name'] ?>
</option>
<?php endwhile; ?>

</select>
</div>

<div class="form-group">
<label>Course</label>

<select name="course_id" required>
<option value="">Select Course</option>

<?php while($c=mysqli_fetch_assoc($courses)): ?>
<option value="<?= $c['id'] ?>">
<?= $c['course_name'] ?>
</option>
<?php endwhile; ?>

</select>
</div>

<div class="form-group">
<label>Issue Date</label>

<input
type="date"
name="issue_date"
value="<?= date('Y-m-d') ?>"
required>
</div>

<button
type="submit"
name="generate"
class="btn">

<i class="fas fa-certificate"></i>
Generate Certificate

</button>

</form>

</div>

<div class="preview">

<div class="certificate">

<div class="ribbon"></div>

<div class="logo">
<i class="fas fa-award"></i>
</div>

<div class="org">
PETTECH ONLINE SERVICES
</div>

<div class="title">
CERTIFICATE OF COMPLETION
</div>

<div class="sub">
This certificate is proudly presented to
</div>

<div class="name">
TRAINEE NAME
</div>

<div class="sub">
for successfully completing
</div>

<div class="course">
COURSE NAME
</div>

<div style="margin-top:40px;">
Issued on <?= date('d M Y') ?>
</div>

<div style="margin-top:50px;" class="seal">
OFFICIAL<br>SEAL
</div>

<div class="footer">

<div class="sign">
Training Manager
</div>

<div class="sign">
Director
</div>

</div>

</div>

</div>

</div>

</div>

</body>
</html>