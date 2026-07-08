<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/permissions.php';

if (
    !hasPermission('services.view') &&
    !hasPermission('services.manage')
) {
    die("Access Denied");
}

/*
|--------------------------------------------------------------------------
| CHECK REQUEST ID
|--------------------------------------------------------------------------
*/

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {

    die("Invalid Service Request.");

}

$id = (int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| FETCH SERVICE REQUEST
|--------------------------------------------------------------------------
*/

$sql = "

SELECT

sr.*,

c.full_name,
c.phone,
c.email,
c.address,

s.service_name,

CONCAT(u.first_name,' ',u.last_name) AS assigned_staff

FROM service_requests sr

LEFT JOIN customers c
ON sr.customer_id = c.id

LEFT JOIN services s
ON sr.service_id = s.id

LEFT JOIN users u
ON sr.assigned_to = u.id

WHERE sr.id=?

LIMIT 1

";

$stmt = $conn->prepare($sql);

$stmt->bind_param("i",$id);

$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows==0){

die("Service Request Not Found.");

}

$request = $result->fetch_assoc();

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>

Service Report #<?= $request['id']; ?>

</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<style>

body{

background:#f5f5f5;

font-family:Arial,Helvetica,sans-serif;

}

.report{

background:white;

width:900px;

margin:30px auto;

padding:40px;

box-shadow:0 5px 20px rgba(0,0,0,.15);

}

.header{

display:flex;

justify-content:space-between;

border-bottom:3px solid #198754;

padding-bottom:20px;

margin-bottom:30px;

}

.company h2{

margin:0;

color:#198754;

font-weight:bold;

}

.company small{

display:block;

color:#666;

}

.title{

text-align:right;

}

.title h3{

margin:0;

color:#0d6efd;

}

.section{

margin-top:25px;

}

.section-title{

background:#198754;

color:white;

padding:10px;

font-weight:bold;

margin-bottom:15px;

}

.table td{

padding:10px;

}

.signature{

margin-top:80px;

display:flex;

justify-content:space-between;

}

.sign{

width:250px;

text-align:center;

}

.line{

border-top:1px solid black;

margin-top:60px;

padding-top:10px;

}

.print-btn{

margin:20px auto;

width:900px;

text-align:right;

}

@media print{

.print-btn{

display:none;

}

body{

background:white;

}

.report{

box-shadow:none;

margin:0;

width:100%;

}

}

</style>

</head>

<body>

<div class="print-btn">

<button

class="btn btn-success"

onclick="window.print()">

🖨 Print Report

</button>

<a

href="completed.php"

class="btn btn-secondary">

Back

</a>

</div>

<div class="report">

<div class="header">

<div class="company">

<h2>PETTECH ONLINE</h2>

<small>Computer Sales & Repairs</small>

<small>Software Development</small>

<small>KRA • eTIMS • Graphic Design</small>

<small>Narok, Kenya</small>

</div>

<div class="title">

<h3>SERVICE REPORT</h3>

<strong>

Reference #

<?= $request['id']; ?>

</strong>

<br>

<?= date('d M Y'); ?>

</div>

</div>

<div class="section">

<div class="section-title">

Customer Information

</div>

<table class="table table-bordered">

<tr>

<th width="200">

Customer

</th>

<td>

<?= htmlspecialchars($request['full_name'] ?? '') ?>

</td>

</tr>

<tr>

<th>Phone</th>

<td>

<?= htmlspecialchars($request['phone'] ?? '') ?>

</td>

</tr>

<tr>

<th>Email</th>

<td>

<?= htmlspecialchars($request['email'] ?? '') ?>

</td>

</tr>

<tr>

<th>Address</th>

<td>

<?= nl2br(htmlspecialchars($request['address'] ?? '')) ?>

</td>

</tr>

</table>

</div>

<div class="section">

<div class="section-title">

Service Details

</div>

<table class="table table-bordered">

<tr>

<th width="200">

Service

</th>

<td>

<?= htmlspecialchars($request['service_name'] ?? '') ?>

</td>

</tr>

<tr>

<th>

Request Title

</th>

<td>

<?= htmlspecialchars($request['request_title'] ?? '') ?>

</td>

</tr>

<tr>

<th>

Priority

</th>

<td>

<?= htmlspecialchars($request['priority'] ?? '') ?>

</td>

</tr>

<tr>

<th>

Assigned Staff

</th>

<td>

<?= htmlspecialchars($request['assigned_staff'] ?? '') ?>

</td>

</tr>

<tr>

<th>

Amount

</th>

<td>

KES <?= number_format((float)($request['amount'] ?? 0),2) ?>

</td>

</tr>

<tr>

<th>

Status

</th>

<td>

<?= htmlspecialchars($request['status'] ?? '') ?>

</td>

</tr>

</table>

</div>
<!-- ===========================================================
REQUEST DESCRIPTION
=========================================================== -->

<div class="section">

<div class="section-title">

Request Description

</div>

<div class="border rounded p-3">

<?= nl2br(htmlspecialchars($request['request_description'] ?? 'No description provided.')) ?>

</div>

</div>

<!-- ===========================================================
COMPLETION DETAILS
=========================================================== -->

<div class="section">

<div class="section-title">

Completion Details

</div>

<table class="table table-bordered">

<tr>

<th width="220">

Completion Notes

</th>

<td>

<?= nl2br(htmlspecialchars($request['completion_notes'] ?? 'No completion notes available.')) ?>

</td>

</tr>

<tr>

<th>

Completed On

</th>

<td>

<?php

if(!empty($request['completed_at'])){

echo date('d M Y h:i A',strtotime($request['completed_at']));

}else{

echo "Not Completed";

}

?>

</td>

</tr>

</table>

</div>

<!-- ===========================================================
PAYMENT SUMMARY
=========================================================== -->

<div class="section">

<div class="section-title">

Payment Summary

</div>

<table class="table table-bordered">

<tr>

<th width="220">

Service Amount

</th>

<td>

<strong>

KES <?= number_format((float)($request['amount'] ?? 0),2); ?>

</strong>

</td>

</tr>

</table>

</div>

<!-- ===========================================================
SIGNATURES
=========================================================== -->

<div class="signature">

<div class="sign">

<div class="line"></div>

<strong>Technician</strong>

<br>

<?= htmlspecialchars($request['assigned_staff'] ?? 'N/A'); ?>

</div>

<div class="sign">

<div class="line"></div>

<strong>Customer</strong>

<br>

Signature

</div>

<div class="sign">

<div class="line"></div>

<strong>Approved By</strong>

<br>

PETTECH ONLINE

</div>

</div>

<!-- ===========================================================
FOOTER
=========================================================== -->

<hr>

<div class="text-center text-muted mt-4">

<p class="mb-1">

<strong>PETTECH ONLINE</strong>

</p>

<p class="mb-1">

Computer Sales • Computer Repair • Software Development • KRA Services • eTIMS • Graphic Design

</p>

<p class="mb-1">

Narok, Kenya

</p>

<p>

This document is system generated.

</p>

</div>

</div>

<script>

window.addEventListener("load", function(){

setTimeout(function(){

window.print();

},500);

});

</script>

</body>

</html>