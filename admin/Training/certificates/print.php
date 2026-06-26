<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    die("Certificate not found.");
}

$id = (int)$_GET['id'];

$query = mysqli_query($conn,"
SELECT
certificates.*,
trainees.full_name,
trainees.trainee_no,
courses.course_name

FROM certificates

LEFT JOIN trainees
ON trainees.id = certificates.trainee_id

LEFT JOIN courses
ON courses.id = certificates.course_id

WHERE certificates.id='$id'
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
<title>Certificate</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

@page{
    size:A4 landscape;
    margin:0;
}

*{
    box-sizing:border-box;
}

body{
    margin:0;
    background:#eee;
    font-family:'Times New Roman',serif;
}

.print-btn{
    position:fixed;
    top:20px;
    right:20px;
    z-index:999;
}

.print-btn button{
    padding:12px 25px;
    border:none;
    border-radius:8px;
    background:#0d6efd;
    color:white;
    cursor:pointer;
    font-size:16px;
}

.certificate{

    width:297mm;
    height:210mm;

    margin:auto;
    background:white;

    position:relative;

    overflow:hidden;

    border:20px solid #caa64d;
}

.inner-border{

    position:absolute;
    top:15px;
    left:15px;
    right:15px;
    bottom:15px;

    border:3px solid #caa64d;
}

.ribbon{
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:12px;

    background:
    linear-gradient(
    90deg,
    #0d6efd,
    #198754,
    #ffc107,
    #dc3545
    );
}

.content{
    padding:50px;
    text-align:center;
}

.logo{

    font-size:80px;
    color:#0d6efd;
    margin-top:10px;
}

.organization{

    font-size:34px;
    font-weight:bold;
    color:#0d6efd;

    letter-spacing:2px;
}

.subtitle{

    margin-top:5px;
    font-size:18px;
    color:#666;
}

.title{

    margin-top:30px;

    font-size:52px;
    font-weight:bold;

    color:#222;

    letter-spacing:4px;
}

.presented{

    margin-top:30px;
    font-size:22px;
}

.name{

    margin-top:20px;

    font-size:46px;
    font-weight:bold;

    color:#111;

    display:inline-block;

    border-bottom:3px solid #bbb;

    padding:10px 50px;
}

.course{

    margin-top:25px;
    font-size:28px;
}

.course strong{
    color:#198754;
}

.desc{

    margin-top:20px;

    font-size:18px;
    width:80%;
    margin-left:auto;
    margin-right:auto;

    line-height:1.8;
}

.certificate-no{

    margin-top:25px;

    font-size:18px;
    font-weight:bold;

    color:#0d6efd;
}

.bottom{

    position:absolute;

    left:60px;
    right:60px;
    bottom:40px;

    display:flex;
    justify-content:space-between;
    align-items:center;
}

.signature{

    width:250px;
    text-align:center;
}

.signature-line{

    border-top:2px solid #000;
    margin-bottom:10px;
}

.seal{

    width:140px;
    height:140px;

    border:8px solid gold;

    border-radius:50%;

    display:flex;
    align-items:center;
    justify-content:center;

    text-align:center;

    font-size:14px;
    font-weight:bold;

    color:goldenrod;
}

.issue-date{

    margin-top:15px;
    font-size:18px;
}

@media print{

.print-btn{
    display:none;
}

body{
    background:white;
}

}

</style>
</head>
<body>

<div class="print-btn">
<button onclick="window.print()">
<i class="fas fa-print"></i>
Print Certificate
</button>
</div>

<div class="certificate">

<div class="inner-border"></div>

<div class="ribbon"></div>

<div class="content">

<div class="logo">
<i class="fas fa-award"></i>
</div>

<div class="organization">
PETTECH ONLINE SERVICES
</div>

<div class="subtitle">
Training & Professional Development Centre
</div>

<div class="title">
CERTIFICATE OF COMPLETION
</div>

<div class="presented">
This Certificate is Proudly Presented To
</div>

<div class="name">
<?= strtoupper(htmlspecialchars($row['full_name'])) ?>
</div>

<div class="course">

For Successfully Completing the Course

<br><br>

<strong>
<?= htmlspecialchars($row['course_name']) ?>
</strong>

</div>

<div class="desc">

This certifies that the above named participant
has successfully completed all training requirements
and demonstrated competence in the stated course.

</div>

<div class="certificate-no">

Certificate Number:
<?= htmlspecialchars($row['certificate_no']) ?>

</div>

<div class="issue-date">

Issued On:
<?= date('d F Y',strtotime($row['issue_date'])) ?>

</div>

</div>

<div class="bottom">

<div class="signature">

<div class="signature-line"></div>

Training Manager

</div>

<div class="seal">

OFFICIAL<br>
SEAL

</div>

<div class="signature">

<div class="signature-line"></div>

Director

</div>

</div>

</div>

<script>
window.onload = function(){
    setTimeout(function(){
        window.print();
    },500);
};
</script>

</body>
</html>