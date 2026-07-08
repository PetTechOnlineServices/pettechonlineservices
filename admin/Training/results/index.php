<?php
require_once '../../../includes/config.php';
require_once '../../../includes/auth.php';

/* =====================================================
   SEARCH
===================================================== */

$search = trim($_GET['search'] ?? '');

$where = "";

if($search!=""){

    $search=mysqli_real_escape_string($conn,$search);

    $where="
    WHERE

    t.full_name LIKE '%$search%'

    OR

    t.trainee_no LIKE '%$search%'

    OR

    c.course_name LIKE '%$search%'

    OR

    a.title LIKE '%$search%'
    ";

}

/* =====================================================
   DASHBOARD STATISTICS
===================================================== */

$totalResults=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessment_results
"))['total'] ?? 0;

$totalTrainees=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(DISTINCT trainee_id) total
FROM assessment_results
"))['total'] ?? 0;

$totalAssessments=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT COUNT(*) total
FROM assessments
"))['total'] ?? 0;

$averageScore=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT ROUND(AVG(marks_obtained),2) avgMarks
FROM assessment_results
"))['avgMarks'] ?? 0;

$highestScore=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT MAX(marks_obtained) highest
FROM assessment_results
"))['highest'] ?? 0;

$lowestScore=mysqli_fetch_assoc(mysqli_query($conn,"
SELECT MIN(marks_obtained) lowest
FROM assessment_results
"))['lowest'] ?? 0;

/* =====================================================
   RESULTS
===================================================== */

$query=mysqli_query($conn,"
SELECT

r.*,

t.full_name,
t.trainee_no,

a.title,

a.total_marks,

c.course_name

FROM assessment_results r

LEFT JOIN trainees t
ON t.id=r.trainee_id

LEFT JOIN assessments a
ON a.id=r.assessment_id

LEFT JOIN courses c
ON c.id=a.course_id

$where

ORDER BY r.created_at DESC
");
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width,initial-scale=1">

<title>

Training Results

</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

body{

margin:0;
padding:20px;

background:#f4f6f9;

font-family:Segoe UI,sans-serif;

}

.container{

max-width:1600px;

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

margin-bottom:20px;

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

.purple{

background:linear-gradient(135deg,#6f42c1,#a370f7);

}

.dark{

background:linear-gradient(135deg,#212529,#495057);

}

.card h2{

margin:0;

font-size:34px;

}

.white-card{

background:white;

padding:20px;

border-radius:15px;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}

.search{

margin-bottom:20px;

}

.search input{

width:100%;

padding:12px;

border:1px solid #ddd;

border-radius:8px;

font-size:15px;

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

.btn{

padding:8px 12px;

border-radius:8px;

text-decoration:none;

display:inline-block;

margin-right:5px;

color:white;

}

.view{

background:#0d6efd;

}

.print{

background:#198754;

}

.transcript{

background:#6f42c1;

}

@media(max-width:768px){

table{

display:block;
overflow-x:auto;

}

.header{

flex-direction:column;

align-items:flex-start;

gap:10px;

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

<i class="fas fa-chart-bar"></i>

Training Results

</h2>

</div>

<div class="cards">

<div class="card blue">

<h2><?= $totalResults ?></h2>

<p>Total Results</p>

</div>

<div class="card green">

<h2><?= $totalTrainees ?></h2>

<p>Trainees Assessed</p>

</div>

<div class="card red">

<h2><?= $totalAssessments ?></h2>

<p>Assessments</p>

</div>

<div class="card orange">

<h2><?= $averageScore ?></h2>

<p>Average Score</p>

</div>

<div class="card purple">

<h2><?= $highestScore ?></h2>

<p>Highest Score</p>

</div>

<div class="card dark">

<h2><?= $lowestScore ?></h2>

<p>Lowest Score</p>

</div>

</div>

<div class="white-card">

<form method="GET" class="search">

<input

type="text"

name="search"

placeholder="Search trainee, course or assessment..."

value="<?= htmlspecialchars($search) ?>">

</form>

<table>

<tr>

<th>#</th>

<th>Trainee</th>

<th>Course</th>

<th>Assessment</th>

<th>Marks</th>

<th>Grade</th>

<th>Remarks</th>

<th>Actions</th>

</tr>
<?php

/*--------------------------------------------------
GRADE FUNCTION
---------------------------------------------------*/

function getGrade($mark){

    if($mark>=70){

        return [
            "grade"=>"Distinction",
            "class"=>"distinction"
        ];

    }

    if($mark>=60){

        return [
            "grade"=>"Merit",
            "class"=>"merit"
        ];

    }

    if($mark>=50){

        return [
            "grade"=>"Credit",
            "class"=>"credit"
        ];

    }

    if($mark>=40){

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

if(mysqli_num_rows($query)>0):

while($row=mysqli_fetch_assoc($query)):

$grade=getGrade($row['marks_obtained']);
?>

<tr>

<td><?= $no++ ?></td>

<td>

<strong>

<?= htmlspecialchars($row['full_name']) ?>

</strong>

<br>

<small>

<?= htmlspecialchars($row['trainee_no']) ?>

</small>

</td>

<td>

<?= htmlspecialchars($row['course_name']) ?>

</td>

<td>

<?= htmlspecialchars($row['title']) ?>

</td>

<td>

<strong>

<?= number_format($row['marks_obtained'],2) ?>

</strong>

/

<?= number_format($row['total_marks'],0) ?>

</td>

<td>

<span class="badge <?= $grade['class'] ?>">

<?= $grade['grade'] ?>

</span>

</td>

<td>

<?= htmlspecialchars($row['remarks'] ?? '') ?>

</td>

<td>

<a
href="view.php?id=<?= $row['id'] ?>"
class="btn view">

<i class="fas fa-eye"></i>

</a>

<a
href="transcript.php?trainee=<?= $row['trainee_id'] ?>"
class="btn transcript">

<i class="fas fa-file-alt"></i>

</a>

<a
href="print.php?id=<?= $row['id'] ?>"
class="btn print"
target="_blank">

<i class="fas fa-print"></i>

</a>

</td>

</tr>

<?php

endwhile;

else:

?>

<tr>

<td colspan="8"
style="text-align:center;padding:40px;">

<i
class="fas fa-chart-line"
style="font-size:60px;color:#ccc;">
</i>

<br><br>

<strong>

No results found.

</strong>

<br><br>

Assessment results have not yet been entered.

</td>

</tr>

<?php endif; ?>

</table>

</div>

</div>

</body>

</html>