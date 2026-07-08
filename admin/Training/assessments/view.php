<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$id=(int)$_GET['id'];

/*
|--------------------------------------------------------------------------
| Assessment Details
|--------------------------------------------------------------------------
*/

$assessment=mysqli_query($conn,"
SELECT

a.*,
c.course_name,
c.course_code

FROM assessments a

LEFT JOIN courses c
ON c.id=a.course_id

WHERE a.id='$id'
");

if(mysqli_num_rows($assessment)==0){

    die("Assessment not found.");

}

$assessment=mysqli_fetch_assoc($assessment);

/*
|--------------------------------------------------------------------------
| Statistics
|--------------------------------------------------------------------------
*/

$total=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessment_results
WHERE assessment_id='$id'
"))['total'];

$average=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT ROUND(AVG(marks_obtained),2) avgMarks
FROM assessment_results
WHERE assessment_id='$id'
"))['avgMarks'];

$highest=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT MAX(marks_obtained) highest
FROM assessment_results
WHERE assessment_id='$id'
"))['highest'];

$lowest=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT MIN(marks_obtained) lowest
FROM assessment_results
WHERE assessment_id='$id'
"))['lowest'];

$pass=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessment_results
WHERE assessment_id='$id'
AND marks_obtained>=40
"))['total'];

$passRate=0;

if($total>0){

$passRate=round(($pass/$total)*100);

}

/*
|--------------------------------------------------------------------------
| Results
|--------------------------------------------------------------------------
*/

$results=mysqli_query($conn,"
SELECT

r.*,

t.full_name,
t.trainee_no

FROM assessment_results r

LEFT JOIN trainees t
ON t.id=r.trainee_id

WHERE r.assessment_id='$id'

ORDER BY r.marks_obtained DESC
");
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>

Assessment Details

</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{

background:#f4f6f9;

font-family:Segoe UI,sans-serif;

margin:0;

padding:20px;

}

.container{

max-width:1500px;

margin:auto;

}

.header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:20px;

}

.cards{

display:grid;

grid-template-columns:
repeat(auto-fit,minmax(220px,1fr));

gap:20px;

margin-bottom:25px;

}

.card{

padding:25px;

border-radius:15px;

color:white;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}

.blue{

background:linear-gradient(135deg,#0d6efd,#5ea0ff);

}

.green{

background:linear-gradient(135deg,#198754,#53d18d);

}

.red{

background:linear-gradient(135deg,#dc3545,#ff7587);

}

.orange{

background:linear-gradient(135deg,#fd7e14,#ffb463);

}

.card h2{

margin:0;

font-size:35px;

}

.white-card{

background:white;

padding:25px;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

margin-bottom:20px;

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

display:block;

font-size:13px;

color:#666;

margin-bottom:5px;

}

.info strong{

font-size:16px;

}

.btn{

padding:10px 16px;

border:none;

border-radius:8px;

text-decoration:none;

display:inline-block;

cursor:pointer;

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

.btn-secondary{

background:#6c757d;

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

padding:5px 10px;

border-radius:20px;

font-size:12px;

font-weight:bold;

}

.distinction{

background:#198754;

color:white;

}

.merit{

background:#0d6efd;

color:white;

}

.credit{

background:#0dcaf0;

color:white;

}

.pass{

background:#ffc107;

color:black;

}

.fail{

background:#dc3545;

color:white;

}

@media(max-width:768px){

.grid{

grid-template-columns:1fr;

}

table{

display:block;

overflow-x:auto;

}

.header{

flex-direction:column;

gap:10px;

align-items:flex-start;

}

}

</style>

</head>

<body>
<?php include '../../../admin/admin_sidebar.php'; ?>
<div class="main">
<div class="container">

<div class="header">

<h2>

<i class="fas fa-file-signature"></i>

Assessment Details

</h2>

<div>

<a
href="edit.php?id=<?= $id ?>"
class="btn btn-warning">

<i class="fas fa-edit"></i>

Edit

</a>

<a
href="marking.php?id=<?= $id ?>"
class="btn btn-success">

<i class="fas fa-marker"></i>

Mark Assessment

</a>

<a
href="index.php"
class="btn btn-secondary">

Back

</a>

</div>

</div>

<div class="cards">

<div class="card blue">

<h2><?= $total ?></h2>

<p>Total Results</p>

</div>

<div class="card green">

<h2><?= $average ?: 0 ?></h2>

<p>Average Score</p>

</div>

<div class="card red">

<h2><?= $highest ?: 0 ?></h2>

<p>Highest Score</p>

</div>

<div class="card orange">

<h2><?= $passRate ?>%</h2>

<p>Pass Rate</p>

</div>

</div>

<div class="white-card">

<h3>

Assessment Information

</h3>

<div class="grid">

<div class="info">

<label>Assessment</label>

<strong><?= htmlspecialchars($assessment['title']) ?></strong>

</div>

<div class="info">

<label>Course</label>

<strong>

<?= htmlspecialchars($assessment['course_name']) ?>

</strong>

</div>

<div class="info">

<label>Course Code</label>

<strong>

<?= htmlspecialchars($assessment['course_code'] ?? '') ?>

</strong>

</div>

<div class="info">

<label>Assessment Type</label>

<strong>

<?= htmlspecialchars($assessment['assessment_type']) ?>

</strong>

</div>

<div class="info">

<label>Total Marks</label>

<strong>

<?= $assessment['total_marks'] ?>

</strong>

</div>

<div class="info">

<label>Date</label>

<strong>

<?= date("d M Y",strtotime($assessment['assessment_date'])) ?>

</strong>

</div>

<div class="info">

<label>Status</label>

<strong>

<?= htmlspecialchars($assessment['status']) ?>

</strong>

</div>

<div class="info">

<label>Description</label>

<strong>

<?= nl2br(htmlspecialchars($assessment['description'] ?? '')) ?>

</strong>

</div>

</div>

</div>

<div class="white-card">

<h3>

Assessment Results

</h3>

<table>

<tr>

<th>#</th>

<th>Trainee No</th>

<th>Name</th>

<th>Marks</th>

<th>Grade</th>

<th>Remarks</th>

</tr>
<?php

/*------------------------------------------
| Grade Function
-------------------------------------------*/
function getGrade($mark){

    if($mark >= 70){
        return [
            "grade"=>"Distinction",
            "class"=>"distinction"
        ];
    }

    if($mark >= 60){
        return [
            "grade"=>"Merit",
            "class"=>"merit"
        ];
    }

    if($mark >= 50){
        return [
            "grade"=>"Credit",
            "class"=>"credit"
        ];
    }

    if($mark >= 40){
        return [
            "grade"=>"Pass",
            "class"=>"pass"
        ];
    }

    return [
        "grade"=>"Fail",
        "class"=>"fail"
    ];

}

$no=1;

if(mysqli_num_rows($results)>0):

while($row=mysqli_fetch_assoc($results)):

    $grade=getGrade($row['marks_obtained']);
?>

<tr>

<td><?= $no++ ?></td>

<td>

<?= htmlspecialchars($row['trainee_no'] ?? '') ?>

</td>

<td>

<?= htmlspecialchars($row['full_name']) ?>

</td>

<td>

<strong>

<?= number_format($row['marks_obtained'],2) ?>

</strong>

/

<?= number_format($assessment['total_marks'],0) ?>

</td>

<td>

<span class="badge <?= $grade['class'] ?>">

<?= $grade['grade'] ?>

</span>

</td>

<td>

<?= htmlspecialchars($row['remarks'] ?? '') ?>

</td>

</tr>

<?php

endwhile;

else:

?>

<tr>

<td colspan="6" style="text-align:center;padding:40px;">

<i class="fas fa-file-excel"
style="font-size:60px;color:#ccc;"></i>

<br><br>

<strong>No assessment results available.</strong>

<br><br>

Results have not yet been entered for this assessment.

<br><br>

<a
href="marking.php?id=<?= $id ?>"
class="btn btn-success">

<i class="fas fa-marker"></i>

Start Marking

</a>

</td>

</tr>

<?php endif; ?>

</table>

</div>

<div class="white-card">

<h3>

Quick Summary

</h3>

<div class="grid">

<div class="info">

<label>Total Candidates</label>

<strong>

<?= $total ?>

</strong>

</div>

<div class="info">

<label>Highest Score</label>

<strong>

<?= $highest ?: 0 ?>

</strong>

</div>

<div class="info">

<label>Lowest Score</label>

<strong>

<?= $lowest ?: 0 ?>

</strong>

</div>

<div class="info">

<label>Average Score</label>

<strong>

<?= $average ?: 0 ?>

</strong>

</div>

<div class="info">

<label>Pass Rate</label>

<strong>

<?= $passRate ?>%

</strong>

</div>

<div class="info">

<label>Assessment Status</label>

<strong>

<?= htmlspecialchars($assessment['status']) ?>

</strong>

</div>

</div>

</div>

<div style="margin-top:20px;display:flex;gap:10px;flex-wrap:wrap;">

<a
href="edit.php?id=<?= $id ?>"
class="btn btn-warning">

<i class="fas fa-edit"></i>

Edit Assessment

</a>

<a
href="marking.php?id=<?= $id ?>"
class="btn btn-success">

<i class="fas fa-marker"></i>

Mark Assessment

</a>

<a
href="index.php"
class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back to Assessments

</a>

</div>

</div>

</body>

</html>